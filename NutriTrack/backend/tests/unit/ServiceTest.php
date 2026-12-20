<?php
use PHPUnit\Framework\TestCase;
final class ServiceTest extends TestCase
{
    public function testInvalidGoalNeverReachesDatabase(): void
    {
        $dao = $this->createMock(NutritionGoalDAO::class);
        $dao->expects(self::never())->method('create');
        $this->expectException(InvalidArgumentException::class);
        (new NutritionGoalService($dao))->createGoal(1,'daily_protein',-1);
    }
    public function testInvalidServing(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new MealEntryService($this->createMock(MealEntryDAO::class)))->addFoodToMeal(1,1,0);
    }
    public function testPrivateFieldsAreRemoved(): void
    {
        $dao = $this->createStub(UserDAO::class);
        $dao->method('getByEmail')->willReturn(['user_id'=>1,'password_hash'=>password_hash('abc12345',PASSWORD_DEFAULT),
            'google_sub'=>'hidden','two_factor_secret'=>'hidden']);
        self::assertSame(['user_id'=>1],(new UserService($dao))->login('user@example.org','abc12345'));
    }
    public function testInvalidToken(): void
    {
        $this->expectExceptionCode(401);
        (new AuthService($this->createStub(UserDAO::class),['jwt_secret'=>random_bytes(32)]))->authenticate('Bearer bad');
    }
}
