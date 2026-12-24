<?php
namespace AstroPHP\Internal\Generated;
final class C992 {
public static function f992($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
$l10 = __mul64(($l3 & 255), $l2);
$l5 = (__ltu64($l10, 137438953441)) ? (((__shru64((__add64($l10, 31)), 5)) & 0xFFFFFFFF)) : 4294967295;
$t0 = ($l5 > 1073741823);
if ($t0) { break 1; }
$l6 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t1 = ($l6 > 2147483644);
if ($t1) { break 1; }
do {
do {
$t2 = $l6;
if ($t2) { break 1; }
$l7 = 4;
$l8 = 0;
break 2;
} while (false);
C87::f87();
$l7 = $l6;
$l8 = 4;
$l9 = 1;
$t3 = C83::f83($l6, 4);
$l6 = $t3;
$t4 = ($l6 === 0);
if ($t4) { break 3; }
$l7 = $l6;
$l8 = $l5;
} while (false);
$l9 = 0;
break 2;
} while (false);
$l8 = 0;
$l9 = 1;
} while (false);
$l8 = $l8;
$l7 = $l7;
do {
do {
do {
$t5 = $l9;
if ($t5) { break 1; }
$t6 = $l4 + 12; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 8; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 4; $t11 = $l8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = ($l2 === 0);
if ($t12) { break 3; }
$l2 = $l2;
$l7 = $l1;
$l8 = 0;
$l9 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l2;
$l7 = $l7;
$t13 = $l7; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l6 = ord($__astroPHP_M[$t13]);
$l2 = $l9;
$l8 = (($l6 << ($l2 & 31)) & 0xFFFFFFFF) | $l8;
do {
do {
$l9 = ($l2 + $l3) & 0xFFFFFFFF;
$t14 = (($l9 & 255) > 31);
if ($t14) { break 1; }
$l9 = $l9;
$l8 = $l8;
break 2;
} while (false);
do {
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l4 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l1 !== (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
C976::f976(($l4 + 4) & 0xFFFFFFFF);
} while (false);
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = (((unpack('V', $__astroPHP_M, $t18)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t20 = $l8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4 + 12; $t22 = ($l1 + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l9 = ($l9 + 4294967264) & 0xFFFFFFFF;
$l8 = $l6 >> (((0 - $l2) & 0xFFFFFFFF) & 31);
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l2 = $l5;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l1 = $l8;
$l8 = $l1;
$l6 = $l9;
$l9 = $l6;
$t23 = ($l5 === 0);
if ($t23) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l8, $l7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = (($l6 & 255) === 0);
if ($t24) { break 1; }
do {
$t25 = $l4 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l2 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l4 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l2 !== (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
C976::f976(($l4 + 4) & 0xFFFFFFFF);
} while (false);
$t28 = $l4 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = (((unpack('V', $__astroPHP_M, $t28)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t30 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4 + 12; $t32 = ($l2 + 1) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
} while (false);
C984::f984(($l4 + 4) & 0xFFFFFFFF);
$t33 = $l4 + 12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l0 + 8; $t35 = unpack('V', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 4; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l0; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
