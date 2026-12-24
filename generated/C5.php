<?php
namespace AstroPHP\Internal\Generated;
final class C5 {
public static function f5($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l6 = ord($__astroPHP_M[$t0]);
do {
do {
$t1 = $l4;
if ($t1) { break 1; }
$l7 = $l6;
$l4 = $l4;
$l3 = $l3;
break 2;
} while (false);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
$l9 = $l8;
$l10 = $l3;
$l7 = $l4;
$l11 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l11;
$l6 = $l7;
$l10 = $l10;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l3 = ($l10 + $l4) & 0xFFFFFFFF;
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l11 = ord($__astroPHP_M[$t3]);
$t4 = $l11 + 1060464; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l7 = ord($__astroPHP_M[$t4]);
$t5 = $l7;
if ($t5) { break 2; }
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l3;
$t6 = ($l6 !== $l3);
if ($t6) { continue 1; }
break;
}
$l7 = $l12;
$l4 = $l6;
$l3 = $l10;
break 3;
} while (false);
do {
$t7 = ($l4 === 0);
if ($t7) { break 1; }
C111::f111($l9, $l10, $l4);
} while (false);
$l10 = 3;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = ($l7 + 4294967204) & 0xFFFFFFFF;
if ($t8 === 0) { break 7; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 2; } elseif ($t8 === 3) { break 2; } elseif ($t8 === 4) { break 2; } elseif ($t8 === 5) { break 2; } elseif ($t8 === 6) { break 9; } elseif ($t8 === 7) { break 2; } elseif ($t8 === 8) { break 2; } elseif ($t8 === 9) { break 2; } elseif ($t8 === 10) { break 5; } elseif ($t8 === 11) { break 2; } elseif ($t8 === 12) { break 2; } elseif ($t8 === 13) { break 2; } elseif ($t8 === 14) { break 2; } elseif ($t8 === 15) { break 2; } elseif ($t8 === 16) { break 2; } elseif ($t8 === 17) { break 2; } elseif ($t8 === 18) { break 4; } elseif ($t8 === 19) { break 2; } elseif ($t8 === 20) { break 2; } elseif ($t8 === 21) { break 2; } elseif ($t8 === 22) { break 6; } elseif ($t8 === 23) { break 2; } elseif ($t8 === 24) { break 3; } elseif ($t8 === 25) { break 8; } else { break 1; }
} while (false);
$l10 = 0;
break 8;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 7;
break 6;
} while (false);
$l10 = 5;
break 5;
} while (false);
$l10 = 4;
break 4;
} while (false);
$l10 = 6;
break 3;
} while (false);
$l10 = 1;
break 2;
} while (false);
$l10 = 8;
} while (false);
$l7 = 34;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = $l10;
if ($t9 === 0) { break 9; } elseif ($t9 === 1) { break 8; } elseif ($t9 === 2) { break 1; } elseif ($t9 === 3) { break 2; } elseif ($t9 === 4) { break 3; } elseif ($t9 === 5) { break 4; } elseif ($t9 === 6) { break 5; } elseif ($t9 === 7) { break 6; } elseif ($t9 === 8) { break 7; } else { break 9; }
} while (false);
$l7 = 47;
break 8;
} while (false);
$l7 = 98;
break 7;
} while (false);
$l7 = 102;
break 6;
} while (false);
$l7 = 110;
break 5;
} while (false);
$l7 = 114;
break 4;
} while (false);
$l7 = 116;
break 3;
} while (false);
$t10 = $l5 + 8; $t11 = 808482140; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = ($l11 & 15) + 1060720; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = $l5 + 13; $t14 = ord($__astroPHP_M[$t12]); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = ($l11 >> (4 & 31)) + 1060720; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = $l5 + 12; $t17 = ord($__astroPHP_M[$t15]); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
C111::f111($l9, ($l5 + 8) & 0xFFFFFFFF, 6);
break 3;
} while (false);
$l7 = 92;
} while (false);
$t18 = $l5 + 15; $t19 = $l7; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l5 + 14; $t21 = 92; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
C111::f111($l8, ($l5 + 14) & 0xFFFFFFFF, 2);
} while (false);
$l10 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = (($l4 ^ 4294967295) + $l6) & 0xFFFFFFFF;
$l11 = 255;
$t22 = ((($l6 + 4294967295) & 0xFFFFFFFF) !== $l4);
if ($t22) { continue 1; }
break;
}
$l7 = 255;
$l4 = (($l4 ^ 4294967295) + $l6) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
$l3 = $l3;
$t23 = $l0; $t24 = $l7; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
do {
$l4 = $l4;
$t25 = ($l4 === 0);
if ($t25) { break 1; }
$t26 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
C111::f111(unpack('V', $__astroPHP_M, $t26)[1], $l3, $l4);
} while (false);
$t27 = $l0; $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
