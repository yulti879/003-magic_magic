<?php
declare(strict_types=1);

require_once 'Classes\Person.php';
require_once 'Classes\PeopleList.php';

$person1 = new Person("Иван Иванов", 30, "ivan@mail.ru", "ivanov", "pass1");
$person2 = new Person("Петр Петров", 25, "petr@mail.ru", "petrov", "pass2");
$person3 = new Person("Мария Сидорова", 28, "maria@mail.ru", "sidorova", "pass3");

$peopleList = new PeopleList();
$peopleList->addPerson($person1);
$peopleList->addPerson($person2);
$peopleList->addPerson($person3);

echo "Список людей:\n";
foreach ($peopleList as $person) {
    echo $person . "\n";
}

echo "\nКоличество людей в списке: " . $peopleList->count() . "\n";

// Демонстрация сериализации
echo "\n" . str_repeat("=", 50) . "\n";
echo "Демонстрация сериализации:\n";

$serialized = serialize($person1);
echo "Сериализовано: " . $serialized . "\n";

// Меняем логин (строка такого же размера)
$modified1 = str_replace('ivanov', 'petrov', $serialized);
echo "После замены 'ivanov' на 'petrov':\n";
echo $modified1 . "\n\n";

// Меняем логин (строка другого размера)
$modified2 = str_replace('ivanov', 'admin', $serialized);
echo "После замены 'ivanov' на 'admin':\n";
echo $modified2 . "\n\n";

// Меняем логин и корректируем длину строки
$modified3 = str_replace('s:6:"ivanov"', 's:5:"admin"', $serialized);
echo "После замены 'ivanov' на 'admin' с корректировкой длины:\n";
echo $modified3 . "\n\n";

// Десериализуем обратно
echo "Десериализация первого варианта:\n";
$restored1 = unserialize($modified1);
echo $restored1 . "\n\n";

echo "Десериализация второго варианта:\n";
$restored2 = unserialize($modified2);
echo $restored2 . "\n\n";

echo "Десериализация третьего варианта:\n";
$restored3 = unserialize($modified3);
echo $modified3 . "\n\n";