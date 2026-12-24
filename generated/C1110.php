<?php
namespace AstroPHP\Internal\Generated;
final class C1110 {
public static function f1110($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l3 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l3) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
C1047::f1047($l0, $l1, $l0);
do {
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 1; }
do {
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l3 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 4; $t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) + $l3) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
