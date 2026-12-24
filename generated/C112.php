<?php
namespace AstroPHP\Internal\Generated;
final class C112 {
public static function f112($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$l2 = __mul32($l3, $l2);
$l1 = $l1;
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = unpack('V', $__astroPHP_M, $t3)[1];
break 2;
} while (false);
$l1 = 0;
} while (false);
$l0 = $l0;
$l2 = $l2;
do {
$l1 = $l1;
$t4 = ($l1 === 0);
if ($t4) { break 1; }
C84::f84($l0, $l2, $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
