<?php
namespace AstroPHP\Internal\Generated;
final class C1205 {
public static function f1205($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
do {
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l4 !== (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
C1804::f1804($l2, 44);
break 2;
} while (false);
$t6 = $l2 + 8; $t7 = ($l4 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = (((unpack('V', $__astroPHP_M, $t8)[1]) + $l4) & 0xFFFFFFFF); $t10 = 44; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
} while (false);
do {
do {
do {
do {
$t11 = $l1; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ord($__astroPHP_M[$t11]);
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 2; } elseif ($t12 === 2) { break 3; } else { break 1; }
} while (false);
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
C1314::f1314(unpack('V', $__astroPHP_M, $t13)[1], $l2);
break 3;
} while (false);
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
C1315::f1315(unpack('V', $__astroPHP_M, $t14)[1], $l2);
break 2;
} while (false);
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
C1316::f1316(unpack('V', $__astroPHP_M, $t15)[1], $l2);
} while (false);
$t16 = $l0 + 4; $t17 = ($l3 + 1) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
