<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4668 {
public static function f4668($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 30; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l1 + 16; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4664::f4664(($l3 + 8) & 0xFFFFFFFF, ord($__astroCompiler_M[$t2]), unpack('V', $__astroCompiler_M, $t3)[1], $l2);
$t4 = $l1 + 31; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = ord($__astroCompiler_M[$t4]);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l6 = ord($__astroCompiler_M[$t6]);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l10 = ord($__astroCompiler_M[$t10]);
do {
do {
$t11 = $l2 + 544; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l11 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l11 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l1 < 32);
if ($t14) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ($l1 < (unpack('V', $__astroCompiler_M, $t15)[1]));
if ($t16) { break 1; }
$t17 = $l2 + 16; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = C7214::f7214($l11, 4, 32);
$l1 = $t19;
$t20 = ($l1 === 0);
if ($t20) { break 4; }
} while (false);
$t21 = $l1 + 28; $t22 = $l4; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l1 + 24; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 20; $t26 = $l9; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 16; $t28 = $l10; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 12; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 8; $t32 = $l6; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l1 + 4; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1; $t36 = $l8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l2 = 1;
break 2;
} while (false);
do {
$t37 = $l1 + 8; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = ((ord($__astroCompiler_M[$t37])) !== 64);
if ($t38) { break 1; }
$t39 = $l1 + 12; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l4 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l4 + 8; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 16; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l4 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 24; $t45 = unpack('V', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l4 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l5 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l4 = unpack('V', $__astroCompiler_M, $t47)[1];
C3684::f3684(($l3 + 32) & 0xFFFFFFFF, ($l2 + 252) & 0xFFFFFFFF, $l1);
$t48 = $l3 + 60; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$l6 = ord($__astroCompiler_M[$t48]);
$t49 = $l3 + 48; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$l7 = ord($__astroCompiler_M[$t49]);
$t50 = $l3 + 52; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l8 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l9 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l1; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l10 = unpack('V', $__astroCompiler_M, $t52)[1];
do {
do {
$t53 = $l2 + 544; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l11 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l11 + 8; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l2 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l2 + 16; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l1 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = ($l1 < 48);
if ($t56) { break 1; }
$l1 = (($l1 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t57 = $l2; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = ($l1 < (unpack('V', $__astroCompiler_M, $t57)[1]));
if ($t58) { break 1; }
$t59 = $l2 + 16; $t60 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
break 2;
} while (false);
$t61 = C7214::f7214($l11, 4, 48);
$l1 = $t61;
$t62 = ($l1 === 0);
if ($t62) { break 4; }
} while (false);
$t63 = $l1 + 12; $t64 = $l5; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l1 + 8; $t66 = $l4; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 4; $t68 = $l9; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1; $t70 = $l10; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l3 + 16; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l1 + 16; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 24; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l1 + 24; $t76 = unpack('V', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 44; $t78 = 4294967295; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l1 + 40; $t80 = $l8; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l1 + 36; $t82 = (($l6 === 255)) ? 4294967295 : $l7; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
$t83 = $l1 + 28; $t84 = 4294967295; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$l2 = 0;
break 2;
} while (false);
C3525::f3525($l3, $l2);
$t85 = $l3 + 4; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l1 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l3; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$l2 = ord($__astroCompiler_M[$t86]);
} while (false);
$t87 = $l0 + 4; $t88 = $l1; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0; $t90 = $l2 & 1; if ($t89 < 0 || $t89 + 1 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
