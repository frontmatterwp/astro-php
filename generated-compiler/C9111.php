<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9111 {
public static function f9111($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
C7486::f7486($l5, $l2, 34);
do {
$t3 = $l5; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 === 4294967294);
if ($t4) { break 1; }
$t5 = $l5 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 28; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 20; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 20; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l5 + 12; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 12; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l5 + 4; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 4; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l0; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 3;
} while (false);
$t19 = $l3 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l7 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
$l9 = 0;
$l10 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t22 = ($l6 === $l10);
if ($t22) { break 1; }
$t23 = ($l1 === 0);
if ($t23) { break 5; }
$t24 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((unpack('V', $__astroCompiler_M, $t24)[1]) === 4294967295);
if ($t25) { break 3; }
$t26 = ($l10 === 0);
if ($t26) { break 4; }
$t27 = $l2 + 228; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((($l9 & (ord($__astroCompiler_M[$t27]))) & 1) === 0);
if ($t28) { break 2; }
break 4;
} while (false);
C7486::f7486($l0, $l2, 34);
break 7;
} while (false);
C7486::f7486($l5, $l2, 32);
$t29 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l11 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = ($l11 === 4294967294);
if ($t30) { break 2; }
$t31 = $l5 + 28; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 28; $t33 = unpack('V', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l5 + 20; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 20; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l5 + 12; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 12; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l5 + 4; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 4; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l0; $t44 = $l11; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 6;
} while (false);
do {
$t45 = ($l10 === 0);
if ($t45) { break 1; }
do {
$t46 = $l9 & 1;
if ($t46) { break 1; }
$t47 = $l2 + 228; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$t48 = (ord($__astroCompiler_M[$t47])) & 1;
if ($t48) { break 2; }
} while (false);
C7486::f7486($l5, $l2, 32);
$t49 = $l5; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l1 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = ($l1 === 4294967294);
if ($t50) { break 1; }
$t51 = $l5 + 28; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 28; $t53 = unpack('V', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l5 + 20; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 20; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l5 + 12; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 12; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l5 + 4; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 4; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l0; $t64 = $l1; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
break 6;
} while (false);
C7486::f7486($l5, $l2, 46);
do {
$t65 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l1 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = ($l1 === 4294967294);
if ($t66) { break 1; }
$t67 = $l5 + 28; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 28; $t69 = unpack('V', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l5 + 20; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 20; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l5 + 12; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 12; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l5 + 4; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 4; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l0; $t80 = $l1; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
break 6;
} while (false);
$l9 = 1;
break 2;
} while (false);
$t81 = $l1 + 4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l1 + 8; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
C9112::f9112($l5, unpack('V', $__astroCompiler_M, $t81)[1], unpack('V', $__astroCompiler_M, $t82)[1], $l2);
do {
$t83 = $l5; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l1 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = ($l1 === 4294967294);
if ($t84) { break 1; }
$t85 = $l5 + 28; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 28; $t87 = unpack('V', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l5 + 20; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 20; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l5 + 12; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 12; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l5 + 4; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 4; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l0; $t98 = $l1; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
break 5;
} while (false);
$l9 = 0;
} while (false);
do {
do {
$t99 = ($l8 !== $l7);
if ($t99) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l11 = ($l8 + 12) & 0xFFFFFFFF;
$t100 = $l3; $t101 = $l11; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$l1 = $l8;
$l8 = $l11;
} while (false);
$t102 = $l4; $t103 = $l1; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1204335, 40, 1204392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
