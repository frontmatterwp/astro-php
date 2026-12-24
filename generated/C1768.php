<?php
namespace AstroPHP\Internal\Generated;
final class C1768 {
public static function f1768($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$l3 = ((unpack('V', $__astroPHP_M, $t0)[1]) - $l2) & 0xFFFFFFFF;
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l6;
$l7 = $l8;
do {
do {
$l8 = $l4;
$t3 = ($l2 !== $l8);
if ($t3) { break 1; }
$l4 = $l8;
$l6 = 0;
break 2;
} while (false);
$l6 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t4 = $l1 + 12; $t5 = $l6; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$l4 = $l6;
$l6 = $l6;
} while (false);
$l4 = $l4;
do {
do {
$l6 = $l6;
$t6 = $l6;
if ($t6) { break 1; }
$l4 = $l4;
break 2;
} while (false);
$t7 = $l6; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l9 = __s8_32(ord($__astroPHP_M[$t7]));
$l10 = $l9;
do {
$t8 = (__s32($l9) <= __s32(4294967295));
if ($t8) { break 1; }
$l4 = $l4;
$l9 = $l10;
break 2;
} while (false);
$l10 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t9 = $l1 + 12; $t10 = $l10; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
do {
do {
$t11 = $l10; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l11 = ord($__astroPHP_M[$t11]);
$l12 = __s8_32($l11 & 255);
$t12 = (__s32($l12) < __s32(4294967232));
if ($t12) { break 1; }
$l4 = $l10;
$l10 = $l11 & 31;
break 2;
} while (false);
$l10 = ($l4 + 4294967294) & 0xFFFFFFFF;
$t13 = $l1 + 12; $t14 = $l10; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
do {
do {
$t15 = $l10; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l11 = ord($__astroPHP_M[$t15]);
$l13 = __s8_32($l11 & 255);
$t16 = (__s32($l13) < __s32(4294967232));
if ($t16) { break 1; }
$l4 = $l10;
$l10 = $l11 & 15;
break 2;
} while (false);
$l10 = ($l4 + 4294967293) & 0xFFFFFFFF;
$t17 = $l1 + 12; $t18 = $l10; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l4 = $l10;
$t19 = $l10; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l10 = ((((ord($__astroPHP_M[$t19])) & 7) << (6 & 31)) & 0xFFFFFFFF) | ($l13 & 63);
} while (false);
$l4 = $l4;
$l10 = (($l10 << (6 & 31)) & 0xFFFFFFFF) | ($l12 & 63);
} while (false);
$l4 = $l4;
$l9 = (($l10 << (6 & 31)) & 0xFFFFFFFF) | ($l9 & 63);
} while (false);
$l9 = $l9;
$l4 = $l4;
do {
do {
$t20 = $l6;
if ($t20) { break 1; }
$l9 = 4294967295;
break 2;
} while (false);
$l9 = $l9;
$l6 = ($l3 + $l4) & 0xFFFFFFFF;
} while (false);
$l6 = $l6;
do {
do {
$l9 = $l9;
$t21 = ($l9 !== 4294967295);
if ($t21) { break 1; }
$l8 = $l7;
$l6 = $l5;
$l9 = 2;
break 2;
} while (false);
$l5 = ($l8 - $l4) & 0xFFFFFFFF;
do {
$t22 = ((($l9 + 4294967287) & 0xFFFFFFFF) < 5);
if ($t22) { break 1; }
$t23 = ($l9 === 32);
if ($t23) { break 1; }
do {
$t24 = ($l9 < 133);
if ($t24) { break 1; }
do {
do {
do {
do {
do {
$l8 = $l9 >> (8 & 31);
$t25 = ($l8 + 4294967274) & 0xFFFFFFFF;
if ($t25 === 0) { break 1; } elseif ($t25 === 1) { break 6; } elseif ($t25 === 2) { break 6; } elseif ($t25 === 3) { break 6; } elseif ($t25 === 4) { break 6; } elseif ($t25 === 5) { break 6; } elseif ($t25 === 6) { break 6; } elseif ($t25 === 7) { break 6; } elseif ($t25 === 8) { break 6; } elseif ($t25 === 9) { break 6; } elseif ($t25 === 10) { break 4; } elseif ($t25 === 11) { break 6; } elseif ($t25 === 12) { break 6; } elseif ($t25 === 13) { break 6; } elseif ($t25 === 14) { break 6; } elseif ($t25 === 15) { break 6; } elseif ($t25 === 16) { break 6; } elseif ($t25 === 17) { break 6; } elseif ($t25 === 18) { break 6; } elseif ($t25 === 19) { break 6; } elseif ($t25 === 20) { break 6; } elseif ($t25 === 21) { break 6; } elseif ($t25 === 22) { break 6; } elseif ($t25 === 23) { break 6; } elseif ($t25 === 24) { break 6; } elseif ($t25 === 25) { break 6; } elseif ($t25 === 26) { break 2; } else { break 3; }
} while (false);
$l8 = (int)(($l9 === 5760));
break 4;
} while (false);
$l8 = (int)(($l9 === 12288));
break 3;
} while (false);
$t26 = $l8;
if ($t26) { break 3; }
$t27 = ($l9 & 255) + 1151721; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l8 = ord($__astroPHP_M[$t27]);
break 2;
} while (false);
$t28 = ($l9 & 255) + 1151721; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l8 = ((ord($__astroPHP_M[$t28])) & 2) >> (1 & 31);
} while (false);
$t29 = $l8 & 1;
if ($t29) { break 2; }
} while (false);
$l8 = $l6;
$l6 = ($l6 + $l5) & 0xFFFFFFFF;
$l9 = 1;
break 2;
} while (false);
$l8 = $l6;
$l6 = ($l6 + $l5) & 0xFFFFFFFF;
$l9 = 0;
} while (false);
$l4 = $l4;
$l5 = $l8;
$l8 = $l5;
$l7 = $l6;
$l6 = $l7;
$l9 = $l9;
$t30 = ($l9 === 0);
if ($t30) { continue 1; }
break;
}
do {
do {
do {
$t31 = ($l9 + 4294967295) & 0xFFFFFFFF;
if ($t31 === 0) { break 1; } elseif ($t31 === 1) { break 2; } else { break 1; }
} while (false);
$t32 = $l0 + 8; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$l4 = 1;
break 2;
} while (false);
$l4 = 0;
} while (false);
$t36 = $l0; $t37 = $l4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
