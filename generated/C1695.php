<?php
namespace AstroPHP\Internal\Generated;
final class C1695 {
public static function f1695($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l4 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
$t7 = C153::f153(($l4 + 32) & 0xFFFFFFFF, 0, 1);
$l5 = $t7 & 255;
$t8 = ($l5 !== 2);
if ($t8) { break 1; }
$t9 = $l4 + 32; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l4 + 36; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t9)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = $l6 + 4; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6; $t14 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l4 + 36; $t16 = ($l5 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
do {
do {
do {
$t17 = $l1 + 20; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l1 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l2 >= $l3);
if ($t19) { break 1; }
$l3 = $l3;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l3;
do {
do {
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = $l2;
$l2 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$t21 = (((unpack('V', $__astroPHP_M, $t20)[1]) + $l2) & 0xFFFFFFFF) + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) === 93);
if ($t22) { break 1; }
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = (($l6 + $l2) & 0xFFFFFFFF) + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) !== 45);
if ($t25) { break 4; }
$l2 = ($l3 + 1) & 0xFFFFFFFF;
$t26 = ($l2 >= $l5);
if ($t26) { break 4; }
$l2 = ($l6 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t27 = $l2 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ((unpack('V', $__astroPHP_M, $t27)[1]) !== 45);
if ($t28) { break 4; }
$t29 = $l2 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 24; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 20; $t33 = ($l3 + 2) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C1694::f1694(($l4 + 12) & 0xFFFFFFFF, $l1);
$t34 = $l4 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l2 = unpack('V', $__astroPHP_M, $t34)[1];
$l3 = $l2;
$t35 = $l4 + 12; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l5 = ord($__astroPHP_M[$t35]);
$t36 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t36 === 0) { break 5; } elseif ($t36 === 1) { break 4; } else { break 2; }
} while (false);
$t37 = $l0; $t38 = 2; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
$t39 = $l4 + 32; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l4 + 15; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l4 + 12; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l0 + 1; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l4 + 40; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l4 + 23; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l4 + 20; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l0 + 9; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l4 + 27; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l0 + 16; $t53 = unpack('V', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
break 5;
} while (false);
do {
$t54 = $l4 + 36; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l4 + 40; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l3 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = ((unpack('V', $__astroPHP_M, $t54)[1]) !== $l3);
if ($t56) { break 1; }
$t57 = C153::f153(($l4 + 32) & 0xFFFFFFFF, $l3, 1);
$l3 = $t57 & 255;
$t58 = ($l3 !== 2);
if ($t58) { break 7; }
} while (false);
$t59 = $l4 + 32; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l4 + 36; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l3 = unpack('V', $__astroPHP_M, $t60)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t59)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t61 = $l6 + 4; $t62 = $l2; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l6; $t64 = $l5; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$t65 = $l4 + 36; $t66 = ($l3 + 1) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l5 = unpack('V', $__astroPHP_M, $t67)[1];
$l3 = $l5;
$t68 = $l1 + 20; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l6 = unpack('V', $__astroPHP_M, $t68)[1];
$l2 = $l6;
$t69 = ($l6 < $l5);
if ($t69) { continue 1; }
break;
}
} while (false);
$t70 = $l1 + 56; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l1 + 24; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l1 = ((unpack('V', $__astroPHP_M, $t70)[1]) + (unpack('V', $__astroPHP_M, $t71)[1])) & 0xFFFFFFFF;
$t72 = C1702::f1702($l1, $l1, 1117089, 17);
$l3 = $t72;
} while (false);
$t73 = $l0; $t74 = 255; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255);
$t75 = $l0 + 4; $t76 = $l3; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l3 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
