<?php
namespace AstroPHP\Internal\Generated;
final class C1010 {
public static function f1010($l0, $l1, $l2) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
$l6 = $l5;
do {
do {
do {
do {
do {
$l5 = $l2 & 255;
$t4 = ($l5 === 0);
if ($t4) { break 1; }
$l7 = __divu(32, $l5);
do {
do {
$t5 = ($l4 === 4294967295);
if ($t5) { break 1; }
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$l5 = ($l5) ? (((((unpack('V', $__astroPHP_M, $t6)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF) : 0;
break 2;
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = (unpack('V', $__astroPHP_M, $t8)[1]) ? (($l1 + 8) & 0xFFFFFFFF) : 0;
} while (false);
$l14 = 0;
do {
$l5 = $l5;
$t9 = ($l5 === 0);
if ($t9) { break 1; }
$t10 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l14 = (__clz32((unpack('V', $__astroPHP_M, $t10)[1])));
do {
do {
$t11 = ($l4 === 4294967295);
if ($t11) { break 1; }
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
break 2;
} while (false);
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
} while (false);
$l14 = __sub64(($l5 << (5 & 63)), $l14);
} while (false);
do {
do {
$l14 = $l14;
$l15 = $l2 & 255;
$l16 = __divu64($l14, $l15);
$l14 = __add64($l16, (((int)(((__sub64($l14, (__mul64($l16, $l15)))) !== 0)))));
$l5 = (__ltu64($l14, 4294967296)) ? (($l14 & 0xFFFFFFFF)) : 4294967295;
$t14 = (__s32($l5) >= __s32(0));
if ($t14) { break 1; }
$l5 = 0;
$l8 = 1;
break 2;
} while (false);
do {
do {
$t15 = $l5;
if ($t15) { break 1; }
$l9 = 1;
$l5 = 0;
break 2;
} while (false);
C87::f87();
do {
$t16 = C83::f83($l5, 1);
$l9 = $t16;
$t17 = $l9;
if ($t17) { break 1; }
$l9 = $l5;
$l5 = 1;
$l8 = 1;
break 3;
} while (false);
$l9 = $l9;
$l5 = $l5;
} while (false);
$l8 = 0;
} while (false);
$l5 = $l5;
$l9 = $l9;
$t18 = $l8;
if ($t18) { break 5; }
$l10 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t19 = $l3 + 12; $t20 = 0; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 8; $t22 = $l9; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 4; $t24 = $l5; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
do {
do {
$t25 = ($l4 === 4294967295);
if ($t25) { break 1; }
$t26 = $l1 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l5 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l9 = unpack('V', $__astroPHP_M, $t27)[1];
break 2;
} while (false);
$l5 = 0;
$l9 = 4;
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ((unpack('V', $__astroPHP_M, $t28)[1]) !== 1);
if ($t29) { break 1; }
$l5 = 1;
$l9 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l9 = $l9;
$l5 = $l5;
$t30 = ($l10 > $l5);
if ($t30) { break 4; }
$l8 = $l2 & 31;
$l6 = ((4294967295 << ($l2 & 31)) & 0xFFFFFFFF) ^ 4294967295;
$t31 = ($l10 === 0);
if ($t31) { break 3; }
$l2 = $l2 & 255;
$t32 = ($l2 > 32);
if ($t32) { break 3; }
$l11 = ($l9 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = (int)(($l2 < 33));
$l2 = ($l9 + 4) & 0xFFFFFFFF;
$l9 = $l9;
break 2;
} while (false);
C1909::f1909(1106060);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l13 = $l2;
$l5 = $l12;
$t33 = $l9; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l2 = unpack('V', $__astroPHP_M, $t33)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$l5 = $l5;
do {
$t34 = $l3 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l9 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l3 + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l9 !== (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
C1856::f1856(($l3 + 4) & 0xFFFFFFFF);
} while (false);
$t37 = $l3 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = (((unpack('V', $__astroPHP_M, $t37)[1]) + $l9) & 0xFFFFFFFF); $t39 = $l2 & $l6; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l3 + 12; $t41 = ($l9 + 1) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l9 = (int)((($l5 & 255) < $l7));
$l5 = ($l5 + $l9) & 0xFFFFFFFF;
$l2 = $l2 >> ($l8 & 31);
$t42 = $l9;
if ($t42) { continue 1; }
break;
}
$l5 = (int)(($l13 === $l11));
$l2 = ($l13 + (($l5) ? 0 : 4)) & 0xFFFFFFFF;
$l9 = $l13;
$t43 = ($l5 === 0);
if ($t43) { continue 1; }
break;
}
} while (false);
do {
do {
$t44 = ($l4 === 4294967295);
if ($t44) { break 1; }
$t45 = $l1 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l2 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l5 = unpack('V', $__astroPHP_M, $t46)[1];
break 2;
} while (false);
do {
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = ((unpack('V', $__astroPHP_M, $t47)[1]) === 1);
if ($t48) { break 1; }
$l2 = 0;
$l5 = 4;
break 2;
} while (false);
$l2 = 1;
$l5 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l5 = $l5;
do {
$l2 = $l2;
$t49 = ($l10 >= $l2);
if ($t49) { break 1; }
do {
$t50 = (($l5 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l2 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = ($l2 === 0);
if ($t51) { break 1; }
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
do {
$t52 = $l3 + 12; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l5 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l3 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ($l5 !== (unpack('V', $__astroPHP_M, $t53)[1]));
if ($t54) { break 1; }
C1856::f1856(($l3 + 4) & 0xFFFFFFFF);
} while (false);
$t55 = $l3 + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = (((unpack('V', $__astroPHP_M, $t55)[1]) + $l5) & 0xFFFFFFFF); $t57 = $l2 & $l6; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
$t58 = $l3 + 12; $t59 = ($l5 + 1) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$l5 = $l2 >> ($l8 & 31);
$l2 = $l5;
$t60 = $l5;
if ($t60) { continue 1; }
break;
}
} while (false);
$t61 = $l3 + 12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l0 + 8; $t63 = unpack('V', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l3 + 4; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$t65 = $l0; $t66 = unpack('P', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1881::f1881($l10, $l2, 1106092);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872(0, $l10, $l5, 1106076);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l5, $l9);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
