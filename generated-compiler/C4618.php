<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4618 {
public static function f4618($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 3; } else { break 1; }
} while (false);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
break 4;
} while (false);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
break 3;
} while (false);
C6306::f6306(($l4 + 24) & 0xFFFFFFFF, $l2);
$t8 = $l4 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l4 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 304; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 308; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C7106::f7106(($l4 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1]);
$t12 = $l4 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
break 2;
} while (false);
C6306::f6306(($l4 + 40) & 0xFFFFFFFF, $l2);
$t14 = $l4 + 40; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l4 + 44; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 304; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l1 + 308; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C7106::f7106(($l4 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1], unpack('V', $__astroCompiler_M, $t17)[1]);
$t18 = $l4 + 36; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l2 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l4 + 32; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
} while (false);
$t20 = $l4 + 52; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 48; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 84; $t25 = 10; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 80; $t27 = ($l4 + 48) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C3967::f3967(($l4 + 56) & 0xFFFFFFFF, 1048674, ($l4 + 80) & 0xFFFFFFFF);
$t28 = $l1 + 548; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l2 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l1 + 304; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l1 + 308; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C974::f974(($l4 + 8) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1]);
do {
do {
do {
$t31 = $l4 + 8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l5 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l5 === 0);
if ($t32) { break 1; }
$t33 = $l4 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C11748::f11748(($l4 + 80) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t33)[1]);
C3498::f3498(($l4 + 68) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
$t34 = $l4 + 68; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = ((unpack('V', $__astroCompiler_M, $t34)[1]) !== 1);
if ($t35) { break 1; }
$t36 = $l1 + 48; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l4 + 72; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l6 = ((unpack('V', $__astroCompiler_M, $t37)[1]) + $l2) & 0xFFFFFFFF;
$t38 = $l1 + 56; $t39 = ((unpack('V', $__astroCompiler_M, $t36)[1]) + $l6) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
do {
$t40 = $l3;
if ($t40) { break 1; }
C3982::f3982(($l4 + 80) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
C3970::f3970(($l4 + 80) & 0xFFFFFFFF, $l1);
} while (false);
$t41 = $l4 + 88; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$l10 = unpack('P', $__astroCompiler_M, $t41)[1];
$t42 = $l4 + 80; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l1 + 288; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l1 + 296; $t46 = $l10; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = ($l6 <= $l2);
if ($t47) { break 1; }
$t48 = $l1 + 304; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l1 + 308; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
C7106::f7106($l4, $l2, $l6, unpack('V', $__astroCompiler_M, $t48)[1], unpack('V', $__astroCompiler_M, $t49)[1]);
$t50 = $l4 + 4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l3 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l7 = unpack('V', $__astroCompiler_M, $t51)[1];
do {
do {
$t52 = $l1 + 544; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l8 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l8 + 8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l9 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l9 + 16; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l5 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = ($l5 < 28);
if ($t55) { break 1; }
$l5 = (($l5 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t56 = $l9; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = ($l5 < (unpack('V', $__astroCompiler_M, $t56)[1]));
if ($t57) { break 1; }
$t58 = $l9 + 16; $t59 = $l5; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
break 2;
} while (false);
$t60 = C7214::f7214($l8, 4, 28);
$l5 = $t60;
$t61 = ($l5 === 0);
if ($t61) { break 4; }
} while (false);
$t62 = $l5 + 24; $t63 = 4294967295; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l5 + 20; $t65 = $l3; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l5 + 16; $t67 = $l7; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l5 + 12; $t69 = $l3; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l5 + 8; $t71 = $l7; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l5 + 4; $t73 = $l6; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l5; $t75 = $l2; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 544; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
C1155::f1155($l0, unpack('V', $__astroCompiler_M, $t76)[1], 0, $l5);
break 2;
} while (false);
$t77 = $l0 + 8; $t78 = 0; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0; $t80 = 4; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l1 + 544; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 12; $t83 = unpack('V', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
} while (false);
C20::f20(($l4 + 56) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l4 + 144) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
