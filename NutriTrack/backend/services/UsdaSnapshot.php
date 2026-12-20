<?php
// USDA FoodData Central SR Legacy, April 2018. Nutrients per 100 g.
final class UsdaSnapshot
{
    public static function search(string $query,int $limit): array
    {
        $terms = preg_split('/[^a-z0-9]+/',strtolower(trim($query)),-1,PREG_SPLIT_NO_EMPTY);
        if (!$terms) return [];
        $path = __DIR__.'/../data/usda-sr.jsonl';
        if (!is_readable($path)) throw new ApiException('Install backend/data/usda-sr.jsonl to use the USDA download.',503);
        $hits = [];
        foreach (new SplFileObject($path) as $line) {
            if (trim($line)==='') continue;
            [$id,$name,$kcal,$protein,$carbs,$fat] = json_decode($line,true,512,JSON_THROW_ON_ERROR);
            $name = preg_replace('/ \(Includes foods for USDA.*?Program\)$/i','',$name);
            $text = strtolower($name);
            $score = strlen($text);
            if (str_starts_with($text,$terms[0].',') || str_starts_with($text,$terms[0].'s,')) $score -= 55;
            foreach ($terms as $term) {
                $position = strpos($text,$term);
                if ($position===false) continue 2;
                $score += min(100,$position)*3;
                if (!preg_match('/\b'.preg_quote($term,'/').'s?\b/',$text)) $score += 400;
            }
            if (str_contains($text,', raw')) $score -= 20;
            if (str_contains($text,'with skin')) $score -= 4;
            $hits[] = [$score, [
                'fdc_id'=>$id,'name'=>$name,'data_type'=>'SR Legacy','source'=>'usda_snapshot',
                'calories'=>$kcal,'protein'=>$protein,'carbohydrates'=>$carbs,'fat'=>$fat
            ]];
        }
        usort($hits,fn($a,$b)=>$a[0]<=>$b[0]);
        return array_column(array_slice($hits,0,$limit),1);
    }
}
