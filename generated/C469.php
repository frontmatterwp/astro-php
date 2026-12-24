<?php
namespace AstroPHP\Internal\Generated;
final class C469 {
public static function f469($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 48; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$l6 = 4294967295;
do {
do {
do {
$t2 = (($l2 & 255) + 4294967155) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
C1867::f1867(1078912, 40, 1081428);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 4294967294;
} while (false);
$t3 = $l1 + 64; $t4 = ((($l5 - $l4) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C828::f828(($l3 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l3 + 13; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l7 = ord($__astroPHP_M[$t5]);
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l8 = ord($__astroPHP_M[$t6]);
$t7 = $l3 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 208; $t9 = 161; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$t10 = $l1 + 72; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l11 = ((unpack('P', $__astroPHP_M, $t10)[1]) & -256) | 161;
$t11 = $l1 + 72; $t12 = $l11; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l1 + 56; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 48; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 64; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l12 = unpack('P', $__astroPHP_M, $t15)[1];
$l13 = (((((unpack('V', $__astroPHP_M, $t13)[1]) - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l12 & 4294967295);
$t16 = $l1 + 64; $t17 = $l13; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
do {
$t18 = $l1 + 200; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l6 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 184; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l10 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l6 >= $l10);
if ($t20) { break 1; }
$l5 = ($l12 & 0xFFFFFFFF);
$l6 = ($l6 << (4 & 31)) & 0xFFFFFFFF;
$l2 = ((($l10 << (4 & 31)) & 0xFFFFFFFF) - $l6) & 0xFFFFFFFF;
$t21 = $l1 + 180; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = ((($l6 + (unpack('V', $__astroPHP_M, $t21)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t22 = $l6; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = (($l6 + 5) & 0xFFFFFFFF); $t25 = 0; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$l4 = ($l2 + 4294967280) & 0xFFFFFFFF;
$l2 = $l4;
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$t26 = $l4;
if ($t26) { continue 1; }
break;
}
$t27 = $l1 + 200; $t28 = $l10; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
} while (false);
$t29 = $l1 + 72; $t30 = 0; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l1 + 64; $t32 = 0; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l0; $t34 = $l13; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l1 + 204; $t36 = 0; if ($t35 < 0 || $t35 + 2 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255);
$t37 = $l0 + 21; $t38 = $l7; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
$t39 = $l0 + 20; $t40 = $l8; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255);
$t41 = $l0 + 16; $t42 = $l9; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 8; $t44 = $l11; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
