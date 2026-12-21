<?php
// models/MenuArrayModel.php  -  data source 1: a PHP array, no database at all.
class MenuArrayModel
{
    public static function items(): array
    {
        return [
            ['id'=>1, 'name'=>'Garlic Prawn Skewers','category'=>'Starters','description'=>'Tiger prawns, garlic butter, lemon','price'=>6.50,'image'=>'img/dish1.jpg','stock'=>20,'rating'=>4.6],
            ['id'=>2, 'name'=>'Salt and Pepper Squid','category'=>'Starters','description'=>'Crisp squid, chilli, spring onion','price'=>8.90,'image'=>'img/dish2.jpg','stock'=>14,'rating'=>4.4],
            ['id'=>3, 'name'=>'Bruschetta Trio','category'=>'Starters','description'=>'Tomato, mushroom and olive on sourdough','price'=>7.50,'image'=>'img/dish3.jpg','stock'=>12,'rating'=>4.3],
            ['id'=>4, 'name'=>'Margherita Pizza','category'=>'Pizza','description'=>'Tomato, mozzarella, fresh basil','price'=>12.99,'image'=>'img/dish4.jpg','stock'=>20,'rating'=>4.8],
            ['id'=>5, 'name'=>'Pepperoni Pizza','category'=>'Pizza','description'=>'Double pepperoni, chilli flakes','price'=>14.99,'image'=>'img/dish5.jpg','stock'=>20,'rating'=>4.7],
            ['id'=>6, 'name'=>'Roast Pumpkin Pizza','category'=>'Pizza','description'=>'Pumpkin, feta, sage, honey','price'=>15.50,'image'=>'img/dish6.jpg','stock'=>0,'rating'=>4.5],
            ['id'=>7, 'name'=>'Caesar Salad','category'=>'Salads','description'=>'Cos lettuce, parmesan, croutons','price'=>8.99,'image'=>'img/dish3.jpg','stock'=>20,'rating'=>4.6],
            ['id'=>8, 'name'=>'Greek Salad','category'=>'Salads','description'=>'Feta, olives, cucumber, oregano','price'=>9.99,'image'=>'img/dish2.jpg','stock'=>10,'rating'=>4.4],
            ['id'=>9, 'name'=>'Spaghetti Bolognese','category'=>'Pasta','description'=>'Slow cooked beef ragu, parmesan','price'=>13.99,'image'=>'img/dish7.jpg','stock'=>20,'rating'=>4.8],
            ['id'=>10, 'name'=>'Penne Arrabbiata','category'=>'Pasta','description'=>'Tomato, garlic, dried chilli','price'=>11.99,'image'=>'img/dish1.jpg','stock'=>16,'rating'=>4.5],
            ['id'=>11, 'name'=>'Pumpkin and Sage Risotto','category'=>'Pasta','description'=>'Arborio rice, pumpkin, parmesan','price'=>16.50,'image'=>'img/dish6.jpg','stock'=>12,'rating'=>4.4],
            ['id'=>12, 'name'=>'Grilled Barramundi','category'=>'Grill','description'=>'Lemon butter, seasonal greens','price'=>24.50,'image'=>'img/dish7.jpg','stock'=>15,'rating'=>4.9],
            ['id'=>13, 'name'=>'Chargrilled Chicken','category'=>'Grill','description'=>'Half chicken, smoked paprika','price'=>19.90,'image'=>'img/dish8.jpg','stock'=>18,'rating'=>4.7],
            ['id'=>14, 'name'=>'Lamb Backstrap','category'=>'Grill','description'=>'Rosemary, red wine jus','price'=>26.90,'image'=>'img/dish5.jpg','stock'=>9,'rating'=>4.8],
            ['id'=>15, 'name'=>'Ember Steak 300g','category'=>'Grill','description'=>'WagyU, burnt butter, watercress','price'=>32.00,'image'=>'img/dish8.jpg','stock'=>7,'rating'=>4.9],
        ];
    }
}
