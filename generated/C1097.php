<?php
namespace AstroPHP\Internal\Generated;
final class C1097 {
public static function f1097($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 65);
if ($t1) { break 1; }
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C1107::f1107($l0, unpack('V', $__astroPHP_M, $t2)[1], $l1);
return;
} while (false);
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l2 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l2 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l2) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
do {
do {
do {
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l3 = ord($__astroPHP_M[$t11]);
$l2 = (int)(($l3 < 40));
$t12 = $l2;
if ($t12) { break 1; }
do {
do {
do {
do {
$t13 = ($l3 + 4294967248) & 0xFFFFFFFF;
if ($t13 === 0) { break 5; } elseif ($t13 === 1) { break 5; } elseif ($t13 === 2) { break 5; } elseif ($t13 === 3) { break 1; } elseif ($t13 === 4) { break 1; } elseif ($t13 === 5) { break 1; } elseif ($t13 === 6) { break 1; } elseif ($t13 === 7) { break 1; } elseif ($t13 === 8) { break 1; } elseif ($t13 === 9) { break 1; } elseif ($t13 === 10) { break 1; } elseif ($t13 === 11) { break 1; } elseif ($t13 === 12) { break 1; } elseif ($t13 === 13) { break 1; } elseif ($t13 === 14) { break 1; } elseif ($t13 === 15) { break 1; } elseif ($t13 === 16) { break 2; } elseif ($t13 === 17) { break 3; } elseif ($t13 === 18) { break 4; } else { break 5; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
C1110::f1110($l0, unpack('V', $__astroPHP_M, $t14)[1], $l1);
break 4;
} while (false);
$t15 = $l1 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
C1111::f1111($l0, unpack('V', $__astroPHP_M, $t15)[1]);
break 3;
} while (false);
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
C1112::f1112($l0, unpack('V', $__astroPHP_M, $t16)[1]);
break 2;
} while (false);
do {
do {
$t17 = $l2;
if ($t17) { break 1; }
$t18 = ((($l3 + 4294967248) & 0xFFFFFFFF) <= 2);
if ($t18) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l2 = $l2;
$t19 = ($l2 === 0);
if ($t19) { break 2; }
C1029::f1029($l0, $l2);
} while (false);
do {
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l2 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l2 === 0);
if ($t21) { break 1; }
do {
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t22)[1])) & 0xFFFFFFFF;
$t23 = $l0 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l2 < (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t25 = $l0 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 4; $t27 = ((unpack('V', $__astroPHP_M, $t25)[1]) + $l2) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
return;
} while (false);
C1902::f1902(1110892);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
