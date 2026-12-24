<?php
namespace AstroPHP\Internal\Generated;
final class C3 {
public static function f3($l0, $l1) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l5 !== $l6);
if ($t4) { break 1; }
$l3 = $l3;
break 2;
} while (false);
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = ($l8 + (unpack('V', $__astroPHP_M, $t7)[1])) & 0xFFFFFFFF;
$l10 = __divu((($l6 - $l5) & 0xFFFFFFFF), 24);
$l0 = $l3;
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l0;
$l12 = $l1;
$l0 = ($l5 + (__mul32($l12, 24))) & 0xFFFFFFFF;
C1760::f1760(($l2 + 8) & 0xFFFFFFFF, $l0);
$l6 = 4294967295;
do {
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l13 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l13 === 0);
if ($t9) { break 1; }
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
C114::f114(($l2 + 20) & 0xFFFFFFFF, $l1, 0, 1, 1);
$t11 = $l2 + 24; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 20; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) === 1);
if ($t13) { break 4; }
$t14 = $l2 + 28; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
do {
do {
$t15 = $l1;
if ($t15) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
$t16 = ($l1 === 0);
if ($t16) { break 1; }
__copy($__astroPHP_M, $l3, $l13, $l1);
} while (false);
$l1 = $l1;
} while (false);
$l3 = $l3;
$l6 = $l6;
} while (false);
$l14 = $l6;
$l15 = $l3;
$l16 = $l1;
$t17 = C1761::f1761($l0);
$l17 = $t17;
$t18 = C1761::f1761($l0);
$l18 = $t18;
$t19 = C1759::f1759($l0);
$l19 = $t19;
$l0 = $l8;
$l1 = 0;
$l3 = 0;
$l6 = 1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l13 = $l3;
$l1 = $l1;
$l0 = $l0;
$l3 = ($l0 + ((int)(($l0 !== $l9)))) & 0xFFFFFFFF;
do {
do {
$l20 = (int)(($l0 === $l9));
$t20 = ($l20 === 0);
if ($t20) { break 1; }
$l21 = $l3;
break 2;
} while (false);
do {
$t21 = $l0; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l22 = __s8_32(ord($__astroPHP_M[$t21]));
$t22 = (__s32($l22) <= __s32(4294967295));
if ($t22) { break 1; }
$l21 = $l3;
$l3 = $l22 & 255;
break 2;
} while (false);
$t23 = $l3; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l23 = (ord($__astroPHP_M[$t23])) & 63;
$l24 = $l22 & 31;
do {
$t24 = ($l22 > 4294967263);
if ($t24) { break 1; }
$l21 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = (($l24 << (6 & 31)) & 0xFFFFFFFF) | $l23;
break 2;
} while (false);
$t25 = $l3 + 1; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l23 = (($l23 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t25])) & 63);
do {
$t26 = ($l22 >= 4294967280);
if ($t26) { break 1; }
$l21 = ($l3 + 2) & 0xFFFFFFFF;
$l3 = $l23 | (($l24 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l21 = ($l3 + 3) & 0xFFFFFFFF;
$t27 = $l3 + 2; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l3 = ((($l23 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t27])) & 63)) | ((($l24 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l22 = $l3;
$l3 = $l21;
do {
do {
$t28 = ($l20 === 0);
if ($t28) { break 1; }
$l0 = $l1;
$l20 = 4294967295;
$l1 = 0;
break 2;
} while (false);
$l0 = ((($l1 - $l0) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l20 = $l22;
$l1 = (int)(($l1 < $l17));
} while (false);
$l1 = $l1;
$l21 = $l0;
do {
$l20 = $l20;
$t29 = ($l20 === 4294967295);
if ($t29) { break 1; }
$t30 = ($l1 === 0);
if ($t30) { break 1; }
$l0 = $l3;
$l1 = $l21;
$t31 = ($l13 + 1) & 0xFFFFFFFF;
$l13 = (int)(($l20 === 10));
$l3 = ($l13) ? 0 : $t31;
$l6 = ($l6 + $l13) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l0 = ($l7 + (__mul32($l11, 28))) & 0xFFFFFFFF;
$t32 = $l0 + 24; $t33 = $l13; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 20; $t35 = $l6; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 16; $t37 = ($l19 + $l18) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 12; $t39 = $l17; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 8; $t41 = $l16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 4; $t43 = $l15; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0; $t45 = $l14; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$l3 = ($l11 + 1) & 0xFFFFFFFF;
$l0 = $l3;
$l6 = ($l12 + 1) & 0xFFFFFFFF;
$l1 = $l6;
$l3 = $l3;
$t46 = ($l6 !== $l10);
if ($t46) { continue 1; }
break;
}
} while (false);
$t47 = $l4; $t48 = $l3; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$t49 = $l2 + 28; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
C1851::f1851($l6, unpack('V', $__astroPHP_M, $t49)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
