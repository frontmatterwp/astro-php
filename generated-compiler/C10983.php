<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10983 {
public static function f10983($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9028::f9028($l3);
$t1 = $l3 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = $l2 + 20; $t3 = $l4; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l5 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 16; $t7 = $l6; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l7 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 12; $t10 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 8; $t13 = $l8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C11462::f11462(($l2 + 64) & 0xFFFFFFFF, $l3);
do {
$t14 = C10456::f10456(($l2 + 64) & 0xFFFFFFFF);
$l5 = $t14;
$t15 = $l5;
if ($t15) { break 1; }
$t16 = $l0; $t17 = 4294967293; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 5;
} while (false);
$t18 = $l5; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l9 = unpack('V', $__astroCompiler_M, $t18)[1];
$l9 = (($l9 > 1)) ? (($l9 + 4294967294) & 0xFFFFFFFF) : 9;
$t19 = ($l9 > 30);
if ($t19) { break 2; }
$t20 = ((1 << ($l9 & 31)) & 0xFFFFFFFF) & 1073753088;
if ($t20) { continue 1; }
break;
}
$t21 = ($l9 === 1);
if ($t21) { break 2; }
} while (false);
$t22 = $l3 + 5; $t23 = $l4; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = $l3; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l5 + 28; $t26 = $l6; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 24; $t28 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l5 + 20; $t30 = $l8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C9729::f9729(($l2 + 24) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t31)[1], 0);
do {
do {
$t32 = $l2 + 24; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = ((unpack('V', $__astroCompiler_M, $t32)[1]) !== 1);
if ($t33) { break 1; }
$t34 = $l2 + 32; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l2 + 64; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l2 + 40; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l2 + 72; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l2 + 48; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l2 + 80; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l2 + 56; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l2 + 88; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l3; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l5 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l5 + 12; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l3 = ((unpack('V', $__astroCompiler_M, $t47)[1]) + $l8) & 0xFFFFFFFF;
$t48 = $l5 + 20; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l5 = ((unpack('V', $__astroCompiler_M, $t48)[1]) - $l8) & 0xFFFFFFFF;
$t49 = $l2 + 28; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l9 = unpack('V', $__astroCompiler_M, $t49)[1];
break 2;
} while (false);
$l3 = ($l2 + 28) & 0xFFFFFFFF;
$t50 = $l3 + 24; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l2 + 88; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l3 + 16; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l2 + 80; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l3 + 8; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l2 + 72; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l3; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l2 + 64; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$l9 = 4294967294;
$t62 = $l2 + 60; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l3 = unpack('V', $__astroCompiler_M, $t62)[1];
} while (false);
$t63 = $l0; $t64 = $l9; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l2 + 64; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 4; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l2 + 72; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 12; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l2 + 80; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 20; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l2 + 88; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 28; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l0 + 40; $t78 = $l5; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0 + 36; $t80 = $l3; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
break 2;
} while (false);
C7514::f7514($l2, ($l5 + 4) & 0xFFFFFFFF);
$t81 = $l2; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l2 + 4; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = $l1 + 4; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
C9717::f9717($l0, ($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t81)[1], unpack('V', $__astroCompiler_M, $t82)[1], $l3, unpack('V', $__astroCompiler_M, $t83)[1]);
} while (false);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
