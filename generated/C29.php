<?php
namespace AstroPHP\Internal\Generated;
final class C29 {
public static function f29($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
do {
do {
$t0 = $l2 + 28; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l4 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$t2 = $l2 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l4;
$t3 = $l0 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
$l3 = $l3;
C1569::f1569(($l2 + 16) & 0xFFFFFFFF, $l3);
$t5 = $l2 + 20; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l8 < $l4);
if ($t7) { break 3; }
$t8 = ($l8 > $l6);
if ($t8) { break 3; }
$t9 = (($l3 + 12) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l9 = ord($__astroPHP_M[$t9]);
do {
$t10 = ($l4 === $l6);
if ($t10) { break 1; }
do {
$t11 = ($l4 === 0);
if ($t11) { break 1; }
$t12 = (($l7 + $l4) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = (__s32((__s8_32(ord($__astroPHP_M[$t12])))) <= __s32(4294967231));
if ($t13) { break 5; }
} while (false);
$t14 = ($l8 === $l6);
if ($t14) { break 1; }
$t15 = (($l7 + $l8) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = (__s32((__s8_32(ord($__astroPHP_M[$t15])))) <= __s32(4294967231));
if ($t16) { break 4; }
} while (false);
$l6 = ($l8 - $l4) & 0xFFFFFFFF;
$l7 = ($l7 + $l4) & 0xFFFFFFFF;
$t17 = (($l3 + 4) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l10 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l11 = unpack('V', $__astroPHP_M, $t18)[1];
do {
$t19 = $l0 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l0; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l8 !== (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
C77::f77($l0);
} while (false);
$t22 = $l0 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = ((unpack('V', $__astroPHP_M, $t22)[1]) + (__mul32($l8, 20))) & 0xFFFFFFFF;
$t23 = $l4 + 16; $t24 = $l9; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$t25 = $l4 + 12; $t26 = $l10; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 8; $t28 = $l11; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 4; $t30 = $l6; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4; $t32 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 8; $t34 = ($l8 + 1) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l8 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l4 = $l8;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t35 = $l8;
if ($t35) { continue 1; }
break;
}
} while (false);
do {
$t36 = $l1 + 92; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = C1750::f1750(unpack('V', $__astroPHP_M, $t36)[1]);
$t38 = $t37;
if ($t38) { break 1; }
$t39 = C1566::f1566($l1);
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 52) & 0xFFFFFFFF);
C1615::f1615($l2, ($l1 + 68) & 0xFFFFFFFF);
do {
$t40 = $l2 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l3 === 0);
if ($t41) { break 1; }
$l3 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t42 = $l2; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = unpack('V', $__astroPHP_M, $t42)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C13::f13($l0, $l4);
$l8 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l3 = $l8;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t43 = $l8;
if ($t43) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1898::f1898($l7, $l6, $l4, $l8, 1060348);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
