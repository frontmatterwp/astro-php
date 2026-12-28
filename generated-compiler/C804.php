<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C804 {
public static function f804($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l6 = ($__astroCompiler_G0 - 496) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
C688::f688(($l6 + 16) & 0xFFFFFFFF);
C10420::f10420(($l6 + 296) & 0xFFFFFFFF, $l1, $l2, ($l6 + 16) & 0xFFFFFFFF);
do {
do {
$t0 = $l6 + 296; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
__copy($__astroCompiler_M, ($l6 + 76) & 0xFFFFFFFF, ($l6 + 296) & 0xFFFFFFFF, 120);
C963::f963(($l6 + 76) & 0xFFFFFFFF, ($l6 + 495) & 0xFFFFFFFF);
$t2 = $l6 + 204; $t3 = $l5; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l6 + 200; $t5 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 196; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C964::f964(($l6 + 76) & 0xFFFFFFFF, ($l6 + 196) & 0xFFFFFFFF);
$t8 = $l6 + 420; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l6 + 428; $t11 = 512; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = $l6 + 412; $t13 = 0; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l6 + 340; $t15 = 2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l6 + 296; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C928::f928(($l6 + 208) & 0xFFFFFFFF, ($l6 + 76) & 0xFFFFFFFF, ($l6 + 296) & 0xFFFFFFFF);
do {
do {
$t18 = $l6 + 284; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) !== 4294967295);
if ($t19) { break 1; }
$t20 = $l6 + 232; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l6 + 456; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l6 + 224; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l6 + 448; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l6 + 216; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l6 + 440; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l6 + 208; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l6 + 432; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
C636::f636(($l6 + 372) & 0xFFFFFFFF, $l1, $l2);
$t32 = $l6 + 360; $t33 = 4294967295; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l6 + 328; $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l6 + 296; $t37 = 0; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
C277::f277(($l6 + 432) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__astroCompiler_M, ($l6 + 296) & 0xFFFFFFFF, ($l6 + 208) & 0xFFFFFFFF, 88);
} while (false);
$t38 = $l6 + 376; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l6 + 380; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l3 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l6 + 212; $t41 = 10; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l6 + 208; $t43 = 1088100; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
C635::f635(($l6 + 468) & 0xFFFFFFFF, 1048670, ($l6 + 208) & 0xFFFFFFFF);
$l7 = ($l6 + 372) & 0xFFFFFFFF;
do {
do {
$t44 = $l6 + 476; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l1 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = ($l1 !== 1);
if ($t45) { break 1; }
$t46 = $l6 + 472; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = (unpack('V', $__astroCompiler_M, $t46)[1]); if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$t48 = $l6 + 480; $t49 = ord($__astroCompiler_M[$t47]); if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l6 + 432; $t51 = 42; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l6 + 208; $t53 = $l4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l6 + 212; $t55 = ($l4 + $l3) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l6 + 220; $t57 = ($l6 + 432) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l6 + 216; $t59 = ($l6 + 480) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
C7492::f7492($l0, ($l6 + 208) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = 0;
C56::f56(($l6 + 8) & 0xFFFFFFFF, ($l1) ? 0 : $l3, 1, 1);
$t60 = $l6 + 488; $t61 = 0; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l6 + 8; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l6 + 480; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
C11748::f11748(($l6 + 208) & 0xFFFFFFFF, ($l6 + 468) & 0xFFFFFFFF, $l4, $l3);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C89::f89(($l6 + 432) & 0xFFFFFFFF, ($l6 + 208) & 0xFFFFFFFF);
$t65 = $l6 + 432; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = ((unpack('V', $__astroCompiler_M, $t65)[1]) !== 1);
if ($t66) { break 2; }
$t67 = $l6 + 436; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l1 = ((unpack('V', $__astroCompiler_M, $t67)[1]) - $l2) & 0xFFFFFFFF;
$l5 = ($l4 + $l2) & 0xFFFFFFFF;
$t68 = $l6 + 440; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l2 = unpack('V', $__astroCompiler_M, $t68)[1];
C117::f117(($l6 + 480) & 0xFFFFFFFF, $l5, $l1);
C117::f117(($l6 + 480) & 0xFFFFFFFF, 1083704, 1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C117::f117(($l6 + 480) & 0xFFFFFFFF, ($l4 + $l2) & 0xFFFFFFFF, ($l3 - $l2) & 0xFFFFFFFF);
$t69 = $l6 + 488; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 8; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l6 + 480; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
} while (false);
C20::f20(($l6 + 468) & 0xFFFFFFFF);
C20::f20($l7);
do {
$t75 = $l6 + 296; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = ((unpack('V', $__astroCompiler_M, $t75)[1]) === 0);
if ($t76) { break 1; }
C11292::f11292(($l6 + 296) & 0xFFFFFFFF);
} while (false);
do {
$t77 = $l6 + 328; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = ((unpack('V', $__astroCompiler_M, $t77)[1]) === 0);
if ($t78) { break 1; }
C929::f929(($l6 + 328) & 0xFFFFFFFF);
} while (false);
C261::f261(($l6 + 360) & 0xFFFFFFFF);
C275::f275(($l6 + 76) & 0xFFFFFFFF);
break 2;
} while (false);
C636::f636($l0, $l1, $l2);
C274::f274(($l6 + 296) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l6 + 496) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
