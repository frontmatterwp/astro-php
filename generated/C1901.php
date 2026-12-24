<?php
namespace AstroPHP\Internal\Generated;
final class C1901 {
public static function f1901($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 1;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l5 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = (__indirect($l1, 'I32,I32->I32'))($l4, 39);
$t4 = $t3;
if ($t4) { break 1; }
$l3 = 1;
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
C1876::f1876($l2, unpack('V', $__astroPHP_M, $t5)[1], 1, 0);
do {
do {
$t6 = $l2 + 13; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l0 = ord($__astroPHP_M[$t6]);
$t7 = ($l0 < 129);
if ($t7) { break 1; }
$t8 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = (__indirect($l1, 'I32,I32->I32'))($l4, unpack('V', $__astroPHP_M, $t8)[1]);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l6 = ord($__astroPHP_M[$t11]);
$t12 = $l5 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = (__indirect(unpack('V', $__astroPHP_M, $t12)[1], 'I32,I32,I32->I32'))($l4, ($l2 + $l6) & 0xFFFFFFFF, ($l0 - $l6) & 0xFFFFFFFF);
$t14 = $t13;
if ($t14) { break 2; }
} while (false);
$t15 = (__indirect($l1, 'I32,I32->I32'))($l4, 39);
$l3 = $t15;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
