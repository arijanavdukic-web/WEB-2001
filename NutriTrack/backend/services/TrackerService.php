<?php
// Coordinate the entity services and apply the same ownership checks to reads and writes.
final class TrackerService
{
    private MealService $meals;
    private MealEntryService $entries;
    private FoodService $foods;
    private NutritionGoalService $goals;
    private DailySummaryService $summaries;
    private UserService $users;

    public function __construct(private PDO $db, private array $user)
    {
        $this->meals = new MealService(new MealDAO($db));
        $this->entries = new MealEntryService(new MealEntryDAO($db));
        $this->foods = new FoodService($db);
        $this->goals = new NutritionGoalService(new NutritionGoalDAO($db));
        $this->summaries = new DailySummaryService(new DailySummaryDAO($db));
        $this->users = new UserService(new UserDAO($db));
    }

    public function list(string $type, array $query): array
    {
        $id = $this->user['user_id'];
        if ($type === 'meal-entries') {
            if (empty($query['meal_id'])) throw new InvalidArgumentException('Select a meal.');
            $this->one('meals',(int)$query['meal_id']);
            return $this->entries->getEntriesByMealId((int)$query['meal_id']);
        }
        return match ($type) {
            'meals'=>$this->meals->getMealsByUserId($id),
            'nutrition-goals'=>$this->goals->getGoalsByUserId($id),
            'daily-summaries'=>$this->summaries->getSummariesByUserId($id),
            'foods'=>empty($query['name']) ? $this->foods->getAllFoods() : $this->foods->searchFoods($query['name']),
            'users'=>$this->users->getAllUsers()
        };
    }

    public function one(string $type, int $id): array
    {
        $row = match ($type) {
            'meals'=>$this->meals->getMealById($id),
            'meal-entries'=>$this->entries->getEntryById($id),
            'nutrition-goals'=>$this->goals->getGoalById($id),
            'daily-summaries'=>$this->summaries->getSummaryById($id),
            'foods'=>$this->foods->getFoodById($id),
            'users'=>$this->users->getUserById($id)
        };
        if (!$row) throw new ApiException('Record not found.',404);
        if ($type === 'meal-entries') $this->one('meals',$row['meal_id']);
        if ($type !== 'users' && isset($row['user_id']) && $row['user_id'] != $this->user['user_id']) {
            throw new ApiException('This record belongs to another account.',403);
        }
        return $row;
    }

    private function validate(string $type, array $data): void
    {
        foreach ($data as $field=>$value) {
            if (!is_scalar($value) || is_bool($value)) throw new InvalidArgumentException('Invalid input.');
            if (str_ends_with($field,'_per_100g') || in_array($field,['serving_grams','target_value','total_calories'])) {
                if (!is_numeric($value) || $value < 0 || $value > 999999.99 ||
                    ($field === 'serving_grams' && ($value < 1 || $value > 5000))) {
                    throw new InvalidArgumentException('Invalid nutrition value.');
                }
            }
            if (in_array($field,['meal_date','summary_date'])) {
                $date = DateTime::createFromFormat('!Y-m-d',$value);
                if (!$date || $date->format('Y-m-d') !== $value) throw new InvalidArgumentException('Invalid date.');
            }
        }
        if (isset($data['meal_type']) && !in_array($data['meal_type'],['breakfast','lunch','dinner','snack'],true)) {
            throw new InvalidArgumentException('Invalid meal type.');
        }
        if ($type === 'foods' && strlen($data['name'] ?? '') > 150) throw new InvalidArgumentException('Food name too long.');
    }

    public function create(string $type, array $data): array
    {
        $this->validate($type,$data);
        $uid = $this->user['user_id'];
        if ($type === 'meal-entries') {
            $this->one('meals',(int)($data['meal_id'] ?? 0));
            $this->one('foods',(int)($data['food_id'] ?? 0));
        }
        if ($type === 'foods' && !isset($data['calories_per_100g'])) throw new InvalidArgumentException('Calories required.');
        $id = match ($type) {
            'meals'=>$this->meals->createMeal($uid,$data['meal_date'] ?? '',$data['meal_type'] ?? ''),
            'meal-entries'=>$this->entries->addFoodToMeal($data['meal_id'],$data['food_id'],$data['serving_grams'] ?? 0),
            'nutrition-goals'=>$this->goals->createGoal($uid,$data['goal_type'] ?? '',$data['target_value'] ?? 0),
            'daily-summaries'=>$this->summaries->createSummary($uid,$data['summary_date'] ?? '',$data['total_calories'] ?? -1),
            'foods'=>$this->foods->createFood($data),
            'users'=>$this->users->register($data['name'] ?? '',$data['email'] ?? '',$data['password'] ?? '')
        };
        return $this->one($type,$id);
    }

    public function update(string $type, int $id, array $data): array
    {
        $this->one($type,$id);
        unset($data['user_id'],$data['role']);
        $this->validate($type,$data);
        match ($type) {
            'meals'=>$this->meals->updateMeal($id,$data),
            'meal-entries'=>$this->entries->updateEntry($id,$data),
            'nutrition-goals'=>$this->goals->updateGoal($id,$data),
            'daily-summaries'=>$this->summaries->updateSummary($id,$data),
            'foods'=>$this->foods->updateFood($id,$data),
            'users'=>$this->users->updateUser($id,$data)
        };
        return $this->one($type,$id);
    }

    public function delete(string $type,int $id): array
    {
        $this->one($type,$id);
        if ($type === 'users' && $id == $this->user['user_id']) throw new ApiException('Cannot delete yourself.',403);
        match ($type) {
            'meals'=>$this->meals->deleteMeal($id),
            'meal-entries'=>$this->entries->removeFoodFromMeal($id),
            'nutrition-goals'=>$this->goals->deleteGoal($id),
            'daily-summaries'=>$this->summaries->deleteSummary($id),
            'foods'=>$this->foods->deleteFood($id),
            'users'=>$this->users->deleteUser($id)
        };
        return ['message'=>'Deleted.'];
    }

    public function logFood(array $data): array
    {
        $this->db->beginTransaction();
        try {
            $food = isset($data['food_id']) ? $this->one('foods',(int)$data['food_id']) : $this->create('foods',$data['food'] ?? []);
            $meal = null;
            foreach ($this->list('meals',[]) as $row) {
                if ($row['meal_date'] === ($data['meal_date'] ?? '') && $row['meal_type'] === ($data['meal_type'] ?? '')) {
                    $meal = $row;
                    break;
                }
            }
            $meal ??= $this->create('meals',array_intersect_key($data,array_flip(['meal_date','meal_type'])));
            $entry = $this->create('meal-entries',['meal_id'=>$meal['meal_id'],'food_id'=>$food['food_id'],
                'serving_grams'=>$data['serving_grams'] ?? 0]);
            $this->db->commit();
            return $entry;
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }
}
