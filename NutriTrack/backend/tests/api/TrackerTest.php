<?php
use PHPUnit\Framework\TestCase;
final class TrackerTest extends TestCase
{
    private string $token = '';
    private function request(string $method,string $path,int $status,array $data=[]): array
    {
        $url = getenv('API_URL') ?: 'http://localhost:8000/backend/api';
        $ch = curl_init($url.$path);
        curl_setopt_array($ch,[CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_RETURNTRANSFER=>true,
            CURLOPT_TIMEOUT=>10,CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.$this->token]]);
        if ($data) curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($data));
        $body = curl_exec($ch);
        self::assertSame($status,curl_getinfo($ch,CURLINFO_HTTP_CODE),"$method $path ".curl_error($ch));
        self::assertJson($body);
        return json_decode($body,true);
    }

    private function account(): array
    {
        $data = ['name'=>'Test','email'=>bin2hex(random_bytes(7)).'@example.org','password'=>bin2hex(random_bytes(10)),'role'=>'admin'];
        $user = $this->request('POST','/auth/register',201,$data);
        self::assertSame('user',$user['role']);
        self::assertArrayNotHasKey('password_hash',$user);
        $this->token = $this->request('POST','/auth/login',200,$data)['token'];
        return $data;
    }

    public function testDiaryPermissionsAndRollback(): void
    {
        $this->request('GET','/meals',401);
        $this->account();
        $a = $this->token;
        $this->request('GET','/users',403);
        $this->request('POST','/foods',403,['name'=>'Test']);
        $food = $this->request('GET','/foods',200)[0];
        $payload = ['food_id'=>$food['food_id'],'meal_date'=>'2026-10-01','meal_type'=>'lunch','serving_grams'=>0];
        $this->request('POST','/diary',400,$payload);
        self::assertSame([],$this->request('GET','/meals',200));
        $payload['serving_grams']=100;
        $entry = $this->request('POST','/diary',201,$payload);
        $id = $entry['entry_id'];
        $meal = $entry['meal_id'];
        $this->request('PUT',"/meal-entries/$id",200,['serving_grams'=>80]);
        $this->account();
        self::assertSame([],$this->request('GET','/meals?user_id=1',200));
        $this->request('GET',"/meal-entries?meal_id=$meal",403);
        $this->request('DELETE',"/meal-entries/$id",403);
        $this->request('PUT',"/meals/$meal",403,['meal_type'=>'snack']);
        $this->token = $a;
        $this->request('DELETE',"/meals/$meal",200);
        $this->request('GET',"/meal-entries/$id",404);
    }

    public function testProfileAndFactor(): void
    {
        $data = $this->account();
        $this->request('PUT','/auth/me',200,['name'=>'Revised','role'=>'admin']);
        $setup = $this->request('POST','/auth/2fa/setup',200,['code'=>'']);
        $otp = OTPHP\TOTP::createFromSecret($setup['setup_key']);
        $this->request('POST','/auth/2fa/enable',200,['code'=>$otp->now()]);
        $this->request('POST','/auth/login',401,$data);
        $this->request('POST','/auth/login',200,$data+['code'=>$otp->now()]);
        $this->request('POST','/auth/2fa/disable',200,['code'=>$otp->now()]);
        $this->request('GET','/users',403);
    }

    public function testGoalAndSummaryLifecycle(): void
    {
        $this->account();
        $goal = $this->request('POST','/nutrition-goals',201,['goal_type'=>'daily_protein','target_value'=>100,'user_id'=>1]);
        self::assertNotEquals(1,$goal['user_id']);
        $id = $goal['goal_id'];
        $this->request('PUT',"/nutrition-goals/$id",400,['target_value'=>-1]);
        $this->request('PUT',"/nutrition-goals/$id",200,['target_value'=>90]);
        $this->request('DELETE',"/nutrition-goals/$id",200);
        $day = ['summary_date'=>'2026-12-20','total_calories'=>1234];
        $row = $this->request('POST','/daily-summaries',201,$day);
        $this->request('POST','/daily-summaries',400,$day);
        $this->request('DELETE','/daily-summaries/'.$row['summary_id'],200);
    }
}
