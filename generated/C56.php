<?php
namespace AstroPHP\Internal\Generated;
final class C56 {
public static function f56($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
$l14 = 0;
$l15 = 0;
$l4 = $l1 >> (1 & 31);
$l5 = $l4;
$l6 = $l2;
$l7 = $l0;
$l8 = ($l0 + (__mul32($l4, 20))) & 0xFFFFFFFF;
$l4 = $l8;
$l8 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l9 = ((__mul32($l1, 20)) + 4294967276) & 0xFFFFFFFF;
$l10 = ($l0 + $l9) & 0xFFFFFFFF;
$l9 = ($l2 + $l9) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l4 = $l4;
$l7 = $l7;
$t0 = $l4 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l7 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l7 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$l2 = (($l0 === $l2)) ? ((int)(((unpack('V', $__astroPHP_M, $t0)[1]) < (unpack('V', $__astroPHP_M, $t1)[1])))) : ((int)(($l0 < $l2)));
$l0 = ($l2) ? $l4 : $l7;
$t4 = $l0; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l6; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l6 + 8; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l0 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l6 + 16; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l0 = $l9;
$l8 = $l8;
$l10 = $l10;
$t13 = $l10 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l8 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l10 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l9 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l8 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l11 = unpack('V', $__astroPHP_M, $t16)[1];
$l9 = (($l9 === $l11)) ? ((int)(((unpack('V', $__astroPHP_M, $t13)[1]) < (unpack('V', $__astroPHP_M, $t14)[1])))) : ((int)(($l9 < $l11)));
$l11 = ($l9) ? $l8 : $l10;
$t17 = $l11 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l0 + 16; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l11 + 8; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l11; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$l11 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l11;
$l12 = ($l6 + 20) & 0xFFFFFFFF;
$l6 = $l12;
$l13 = ($l7 + (__mul32(($l2 ^ 1), 20))) & 0xFFFFFFFF;
$l7 = $l13;
$l2 = ($l4 + (__mul32($l2, 20))) & 0xFFFFFFFF;
$l4 = $l2;
$l14 = ($l8 + (__mul32(((0 - $l9) & 0xFFFFFFFF), 20))) & 0xFFFFFFFF;
$l8 = $l14;
$l15 = ((((__mul32($l9, 20)) + $l10) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
$l10 = $l15;
$l9 = ($l0 + 4294967276) & 0xFFFFFFFF;
$t26 = $l11;
if ($t26) { continue 1; }
break;
}
$l6 = ($l14 + 20) & 0xFFFFFFFF;
do {
do {
$t27 = $l1 & 1;
if ($t27) { break 1; }
$l4 = $l2;
$l7 = $l13;
break 2;
} while (false);
$l7 = (int)(($l13 < $l6));
$l4 = ($l7) ? $l13 : $l2;
$t28 = $l4 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l12 + 16; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4 + 8; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l12 + 8; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l4; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l12; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$l4 = ($l2 + (__mul32(((int)(($l13 >= $l6))), 20))) & 0xFFFFFFFF;
$l7 = ($l13 + (__mul32($l7, 20))) & 0xFFFFFFFF;
} while (false);
$l4 = $l4;
do {
$t37 = ($l7 !== $l6);
if ($t37) { break 1; }
$t38 = ($l4 !== (($l15 + 20) & 0xFFFFFFFF));
if ($t38) { break 1; }
return;
} while (false);
C1919::f1919();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
