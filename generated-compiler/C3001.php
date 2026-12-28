<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3001 {
public static function f3001($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 52; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l1 + 44; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
C5931::f5931(($l3 + 64) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$t5 = $l3 + 68; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t5)[1]), 48);
$t6 = $l3 + 64; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l6 === 0);
if ($t7) { break 2; }
do {
$t8 = $l7 + 36; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l8 === 0);
if ($t9) { break 1; }
do {
$t10 = $l8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l9 = ord($__astroCompiler_M[$t10]);
$t11 = ($l9 > 19);
if ($t11) { break 1; }
$t12 = ((1 << ($l9 & 31)) & 0xFFFFFFFF) & 526383;
if ($t12) { break 2; }
} while (false);
$t13 = C6181::f6181($l8);
$t14 = ($t13 === 0);
if ($t14) { break 3; }
} while (false);
$l7 = ($l7 + 48) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l2 + 224) & 0xFFFFFFFF;
$t15 = $l2 + 308; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C3434::f3434($l9, unpack('V', $__astroCompiler_M, $t15)[1], 4);
$l7 = $t16;
$t17 = $l1 + 60; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l8 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l1 + 60; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = ($l8 === 0);
if ($t20) { break 2; }
C5782::f5782($l9, $l8, $l7);
do {
do {
$t21 = $l6;
if ($t21) { break 1; }
$t22 = $l3 + 76; $t23 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 72; $t25 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C1863::f1863(($l3 + 72) & 0xFFFFFFFF, $l5);
$t26 = C2990::f2990($l2);
C2996::f2996(($l3 + 24) & 0xFFFFFFFF, $l0, $t26, $l4, $l8, $l2);
$t27 = $l3 + 104; $t28 = 0; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 96; $t30 = 4; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l2 + 352; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l6 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l3 + 108; $t33 = $l6; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l8 = 15;
$t34 = $l3 + 28; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l9 = unpack('V', $__astroCompiler_M, $t34)[1];
break 2;
} while (false);
$t35 = C2992::f2992($l5, $l7, $l2);
$t36 = $l1 + 44; $t37 = $t35; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
C2996::f2996(($l3 + 56) & 0xFFFFFFFF, $l0, $l5, $l4, $l8, $l2);
$t38 = $l3 + 60; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l6 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = C1098::f1098(1100801, 5);
$l8 = $t39;
$t40 = $l3 + 92; $t41 = 4294967295; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 88; $t43 = $l8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l3 + 84; $t45 = 5; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 80; $t47 = 1100801; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l3 + 72; $t49 = 0; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l2 + 352; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
C2472::f2472(($l3 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t50)[1], 0, 0, 15, $l6, ($l3 + 72) & 0xFFFFFFFF, 0);
$t51 = $l3 + 52; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l9 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l2 + 352; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
C2471::f2471(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t52)[1], 0, 0);
$t53 = $l3 + 44; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l6 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l2 + 352; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
C2507::f2507(($l3 + 112) & 0xFFFFFFFF, 1096320, 9, unpack('V', $__astroCompiler_M, $t54)[1]);
C2720::f2720(($l3 + 32) & 0xFFFFFFFF, $l2, 0, 0, ($l3 + 112) & 0xFFFFFFFF, 1);
$t55 = $l2 + 352; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l8 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 36; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l3 + 124; $t58 = unpack('V', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 + 120; $t60 = 7; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255);
$t61 = $l3 + 116; $t62 = $l6; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 112; $t64 = 27; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255);
C1141::f1141(($l3 + 96) & 0xFFFFFFFF, $l8, ($l3 + 112) & 0xFFFFFFFF);
$t65 = $l2 + 352; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l6 = unpack('V', $__astroCompiler_M, $t65)[1];
$l8 = 49;
} while (false);
C1096::f1096(($l3 + 16) & 0xFFFFFFFF, $l6, 0, 0, $l8, $l9, ($l3 + 96) & 0xFFFFFFFF);
$t66 = $l2 + 352; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l3 + 20; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
C2773::f2773(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t66)[1], 0, 0, 15, unpack('V', $__astroCompiler_M, $t67)[1]);
$t68 = $l3 + 12; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l8 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l1 + 65; $t70 = 0; if ($t69 < 0 || $t69 + 2 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255);
$t71 = $l2 + 352; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l6 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l3 + 124; $t73 = $l6; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l3 + 120; $t75 = 0; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l3 + 112; $t77 = 4; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
C1155::f1155(($l3 + 72) & 0xFFFFFFFF, $l6, 12, $l8);
$t78 = C2778::f2778($l6, 0, 0, ($l3 + 112) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
$l6 = $t78;
$t79 = $l1 + 60; $t80 = $l7; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l1 + 52; $t82 = $l6; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 128) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1100904);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
