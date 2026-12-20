<?php
use Firebase\JWT\{JWT,Key};
use OTPHP\TOTP;

final class AuthService
{
    private UserService $users;
    public function __construct(private UserDAO $dao, private array $config)
    {
        $this->users = new UserService($dao);
        if (strlen($config['jwt_secret'] ?? '') < 32) {
            throw new RuntimeException('Configure a JWT secret.');
        }
    }

    public function register(array $data): array
    {
        $id = $this->users->register($data['name'] ?? '', $data['email'] ?? '', $data['password'] ?? '');
        return $this->users->getUserById($id);
    }

    public function login(array $data): array
    {
        $user = $this->users->login($data['email'] ?? '', $data['password'] ?? '');
        if (!$user) throw new ApiException('Incorrect email or password.', 401);
        return $this->session($user['user_id'], $data['code'] ?? '');
    }

    public function google(array $data): array
    {
        $client = $this->config['google_client_id'] ?? '';
        if (!$client) throw new ApiException('Google sign-in is disabled.', 503);
        $request = curl_init('https://www.googleapis.com/oauth2/v1/certs');
        curl_setopt_array($request, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_TIMEOUT=>6]);
        $certs = json_decode(curl_exec($request) ?: '{}', true);
        if (!$certs) throw new ApiException('Google is unavailable.', 503);
        try {
            $claims = JWT::decode($data['id_token'] ?? '', array_map(fn($cert)=>new Key($cert,'RS256'), $certs));
        } catch (Throwable) {
            throw new ApiException('Invalid Google credential.',401);
        }
        if (!in_array($claims->iss ?? '', ['accounts.google.com','https://accounts.google.com'],true)
            || ($claims->aud ?? '') !== $client || ($claims->email_verified ?? false) !== true
            || empty($claims->exp) || empty($claims->sub) || empty($claims->email)) {
            throw new ApiException('Invalid Google account.',401);
        }
        $user = $this->dao->getByEmail($claims->email);
        if ($user && $user['google_sub'] !== $claims->sub) {
            throw new ApiException('Use the original login method for this email.',403);
        }
        $id = $user['user_id'] ?? $this->dao->create([
            'name'=>$claims->name ?? 'Google user','email'=>$claims->email,
            'google_sub'=>$claims->sub,'password_hash'=>password_hash(bin2hex(random_bytes(32)),PASSWORD_DEFAULT)
        ]);
        return $this->session($id, $data['code'] ?? '');
    }

    private function session(int $id, string $code): array
    {
        $row = $this->dao->getById($id);
        if (!$row) throw new ApiException('Account unavailable.',401);
        if (array_diff(['role','two_factor_enabled','two_factor_secret','google_sub'],array_keys($row))) {
            throw new ApiException('Account fields missing. Run REPAIR-LOGIN.cmd in the active project folder.',503);
        }
        if ($row['two_factor_enabled']) $this->verifyCode($row, $code);
        $token = JWT::encode(['iss'=>'nutritrack','sub'=>(string)$id,'iat'=>time(),'exp'=>time()+3600],
            $this->config['jwt_secret'],'HS256');
        return ['token'=>$token,'user'=>$this->users->getUserById($id)];
    }

    public function authenticate(string $header): array
    {
        try {
            if (!preg_match('/^Bearer (\S+)$/i',$header,$match)) throw new UnexpectedValueException();
            $claims = JWT::decode($match[1],new Key($this->config['jwt_secret'],'HS256'));
            if (($claims->iss ?? '') !== 'nutritrack' || empty($claims->exp) || empty($claims->sub)) {
                throw new UnexpectedValueException();
            }
        } catch (UnexpectedValueException|DomainException $e) {
            throw new ApiException('Please sign in again.',401);
        }
        return $this->users->getUserById($claims->sub) ?: throw new ApiException('Account unavailable.',401);
    }

    private function verifyCode(array $row, string $code): void
    {
        if (empty($row['two_factor_secret']) || !preg_match('/^\d{6}$/D',$code)
            || !TOTP::createFromSecret($row['two_factor_secret'])->verify($code)) {
            throw new ApiException('Enter a valid authenticator code.',401);
        }
    }

    public function twoFactor(int $id, string $action, string $code): array
    {
        $row = $this->dao->getById($id);
        if ($action === 'setup') {
            if (!$row) throw new ApiException('Account unavailable.',401);
        if (array_diff(['role','two_factor_enabled','two_factor_secret','google_sub'],array_keys($row))) {
            throw new ApiException('Account fields missing. Run REPAIR-LOGIN.cmd in the active project folder.',503);
        }
        if ($row['two_factor_enabled']) throw new ApiException('Already enabled.',409);
            $otp = TOTP::generate();
            $this->dao->update($id,['two_factor_secret'=>$otp->getSecret()]);
            return ['setup_key'=>$otp->getSecret()];
        }
        if (!in_array($action,['enable','disable'],true)) throw new ApiException('Unknown action.',404);
        $this->verifyCode($row,$code);
        $changes = ['two_factor_enabled'=>(int)($action==='enable')];
        if ($action==='disable') $changes['two_factor_secret']=null;
        $this->dao->update($id,$changes);
        return ['message'=>'Authenticator updated.'];
    }
}
