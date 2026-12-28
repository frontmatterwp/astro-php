<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5999 {
public static function f5999($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$l7 = (($l6 === 4294967294)) ? $l5 : $l1;
$t2 = $l7; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l7 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
break 2;
} while (false);
$t5 = $l7 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
} while (false);
do {
do {
do {
do {
$t6 = ($l2 >= $l7);
if ($t6) { break 1; }
do {
do {
$t7 = ($l6 === 4294967294);
if ($t7) { break 1; }
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l4 + 40; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('P', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 32; $t13 = $l8; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
do {
do {
$t14 = ((($l8 & 0xFFFFFFFF)) === 4294967295);
if ($t14) { break 1; }
C5975::f5975(($l4 + 60) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, $l2);
C6083::f6083(($l4 + 60) & 0xFFFFFFFF);
break 2;
} while (false);
$t15 = ($l2 >= 2);
if ($t15) { break 5; }
$t16 = ($l2 !== 1);
if ($t16) { break 1; }
$t17 = $l4 + 36; $t18 = 0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
C6029::f6029(($l4 + 32) & 0xFFFFFFFF);
$t19 = $l4 + 40; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l4 + 56; $t21 = unpack('V', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 32; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l4 + 48; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
break 2;
} while (false);
C6039::f6039(($l4 + 24) & 0xFFFFFFFF, $l5);
$t25 = $l4 + 24; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l4 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C6055::f6055(($l4 + 16) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1], 1155556);
$t27 = $l4 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l4 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C6020::f6020(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1]);
} while (false);
$t29 = (($l3 & 255) === 0);
if ($t29) { break 3; }
$l1 = 0;
$l6 = (0 - $l3) & 0xFFFFFFFF;
do {
do {
$t30 = $l4 + 48; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = ((unpack('V', $__astroCompiler_M, $t30)[1]) === 4294967295);
if ($t31) { break 1; }
$t32 = $l4 + 56; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l1 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l4 + 52; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = unpack('V', $__astroCompiler_M, $t33)[1];
break 2;
} while (false);
$l2 = 4;
$t34 = $l4 + 52; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = ((unpack('V', $__astroCompiler_M, $t34)[1]) !== 1);
if ($t35) { break 1; }
$l2 = ($l4 + 56) & 0xFFFFFFFF;
$l1 = 1;
} while (false);
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l3 = $l3 & 31;
$l5 = $l6 & 31;
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t36 = ($l1 === 0);
if ($t36) { break 2; }
$l6 = ($l7 + $l1) & 0xFFFFFFFF;
$t37 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l6;
$l6 = unpack('V', $__astroCompiler_M, $t37)[1];
$t39 = $t38; $t40 = ($l6 >> ($l3 & 31)) | $l2; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l2 = ($l6 << ($l5 & 31)) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t41 = $l4 + 48; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = ((unpack('V', $__astroCompiler_M, $t41)[1]) === 4294967295);
if ($t42) { break 1; }
$t43 = $l4 + 56; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l1 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = ($l1 === 0);
if ($t44) { break 5; }
$t45 = $l4 + 52; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = (((((unpack('V', $__astroCompiler_M, $t45)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = unpack('V', $__astroCompiler_M, $t46)[1];
if ($t47) { break 5; }
break 2;
} while (false);
$t48 = $l4 + 52; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = ((unpack('V', $__astroCompiler_M, $t48)[1]) !== 1);
if ($t49) { break 4; }
$t50 = $l4 + 56; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = unpack('V', $__astroCompiler_M, $t50)[1];
if ($t51) { break 4; }
} while (false);
C6024::f6024(($l4 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t52 = ($l6 === 4294967294);
if ($t52) { break 1; }
$t53 = $l0; $t54 = $l6; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1 + 8; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l1 = (int)(($l6 === 4294967295));
$t56 = $l0 + 8; $t57 = ($l1) ? (unpack('V', $__astroCompiler_M, $t55)[1]) : 0; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0 + 4; $t59 = ($l1) ? 0 : $l5; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
break 4;
} while (false);
$t60 = 0 + 1154780; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 8; $t62 = unpack('V', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = 0 + 1154772; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
break 3;
} while (false);
C11753::f11753(1154784, 26, 1154812);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t66 = $l4 + 56; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 8; $t68 = unpack('V', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l4 + 48; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
} while (false);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
