--TEST--
GH-25919: Type confusion in closure static variables after clone / Closure::bindTo()
--FILE--
<?php

function init($value) {
    echo "init\n";
    return $value;
}

echo "Array initializer:\n";
$c = function () {
    static $x = array_merge([1], [2]);
    return $x;
};
var_dump($c());
$d = clone $c;
var_dump($d());
$e = $c->bindTo(null);
var_dump($e());

echo "\nInt initializer:\n";
$c = function () {
    static $x = init(1);
    return $x++;
};
var_dump($c(), $c());
$d = clone $c;
$e = $c->bindTo(new stdClass);
var_dump($d(), $d(), $e(), $c());

echo "\nNull initializer:\n";
$c = function () {
    static $x = init(null);
    return $x;
};
var_dump($c());
$d = clone $c;
var_dump($d());
$e = Closure::bind($c, null, null);
var_dump($e());

echo "\nUninitialized when copied:\n";
$c = function () {
    static $x = init(42);
    return $x;
};
$d = clone $c;
var_dump($d(), $d(), $c());

?>
--EXPECT--
Array initializer:
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}

Int initializer:
init
int(1)
int(2)
int(3)
int(4)
int(3)
int(3)

Null initializer:
init
NULL
NULL
NULL

Uninitialized when copied:
init
init
int(42)
int(42)
int(42)
