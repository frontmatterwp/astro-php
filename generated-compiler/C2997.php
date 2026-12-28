<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2997 {
public static function f2997($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 340; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
do {
$t2 = $l3; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$l3 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8));
$t3 = ($l3 === 7);
if ($t3) { break 1; }
$t4 = ($l3 !== 61);
if ($t4) { break 2; }
do {
$t5 = C6197::f6197(($l4 + 8) & 0xFFFFFFFF);
$l1 = $t5;
$t6 = ($l1 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
break 4;
} while (false);
$t13 = $l0; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 3;
} while (false);
$t15 = $l4 + 29; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ord($__astroCompiler_M[$t15]);
if ($t16) { break 1; }
C6145::f6145(($l2 + 32) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
do {
do {
do {
$t17 = $l2 + 32; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) === 4294967294);
if ($t18) { break 1; }
$t19 = $l2 + 40; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 64; $t21 = unpack('V', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 32; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 56; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
C3367::f3367(($l2 + 24) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
$t25 = $l2 + 24; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l3 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l2 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = C2986::f2986($l3, $l4);
$t28 = $t27;
if ($t28) { break 1; }
$t29 = C7071::f7071($l3, $l4);
$t30 = $t29;
if ($t30) { break 2; }
} while (false);
$t31 = $l1 + 352; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l5 = unpack('V', $__astroCompiler_M, $t31)[1];
C2726::f2726(($l2 + 68) & 0xFFFFFFFF, ($l4 + 1) & 0xFFFFFFFF, $l5);
$t32 = $l2 + 84; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 88; $t35 = ($l3 + $l4) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = C3000::f3000(($l2 + 84) & 0xFFFFFFFF);
$l1 = $t36;
$t37 = ($l1 === 4294967295);
if ($t37) { break 3; }
$t38 = ($l1 > 127);
if ($t38) { break 2; }
$t39 = $l1 + 1173440; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = (((ord($__astroCompiler_M[$t39])) & 1) === 0);
if ($t40) { break 3; }
do {
$t41 = $l2 + 72; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l3 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l2 + 76; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ($l3 !== (unpack('V', $__astroCompiler_M, $t42)[1]));
if ($t43) { break 1; }
C7217::f7217(($l2 + 68) & 0xFFFFFFFF);
$t44 = $l2 + 72; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l3 = unpack('V', $__astroCompiler_M, $t44)[1];
} while (false);
$t45 = $l3; $t46 = $l1; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
$t47 = $l2 + 72; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l2 + 72; $t49 = ((unpack('V', $__astroCompiler_M, $t47)[1]) + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
break 3;
} while (false);
$t50 = $l2 + 56; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = ((unpack('V', $__astroCompiler_M, $t50)[1]) === 4294967295);
if ($t51) { break 3; }
$t52 = $l2 + 60; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l2 + 64; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l1 + 352; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
C2507::f2507(($l2 + 44) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t52)[1], unpack('V', $__astroCompiler_M, $t53)[1], unpack('V', $__astroCompiler_M, $t54)[1]);
break 6;
} while (false);
$t55 = ((($l1 > 261631)) ? 1078976 : ((($l1 >> (9 & 31)) + 1183912) & 0xFFFFFFFF)); if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = (((((ord($__astroCompiler_M[$t55])) << (5 & 31)) & 0xFFFFFFFF) + (($l1 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1186560; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$t57 = ((((ord($__astroCompiler_M[$t56])) >> (($l1 & 7) & 31)) & 1) === 0);
if ($t57) { break 1; }
$t58 = $l2 + 44; $t59 = 0; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
C2531::f2531(($l2 + 16) & 0xFFFFFFFF, $l1, ($l2 + 44) & 0xFFFFFFFF);
$t60 = $l2 + 16; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l4 = unpack('V', $__astroCompiler_M, $t60)[1];
do {
$t61 = $l2 + 76; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l2 + 72; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l3 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l2 + 20; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l1 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = ((((unpack('V', $__astroCompiler_M, $t61)[1]) - $l3) & 0xFFFFFFFF) >= $l1);
if ($t64) { break 1; }
C7213::f7213(($l2 + 68) & 0xFFFFFFFF, $l1);
$t65 = $l2 + 72; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l3 = unpack('V', $__astroCompiler_M, $t65)[1];
} while (false);
do {
$t66 = ($l1 === 0);
if ($t66) { break 1; }
__copy($__astroCompiler_M, $l3, $l4, $l1);
} while (false);
$t67 = $l2 + 72; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l2 + 72; $t69 = ((unpack('V', $__astroCompiler_M, $t67)[1]) + $l1) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
} while (false);
$t70 = $l2 + 84; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l2 + 44; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l3;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t73 = C3000::f3000(($l2 + 44) & 0xFFFFFFFF);
$l1 = $t73;
$t74 = ($l1 === 32);
if ($t74) { break 1; }
$t75 = ($l1 !== 4294967295);
if ($t75) { break 3; }
$t76 = $l2 + 72; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l3 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l2 + 68; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l1 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = ($l3 === $l1);
if ($t78) { break 9; }
$t79 = C2986::f2986($l1, ($l3 - $l1) & 0xFFFFFFFF);
$l3 = $t79;
$t80 = $l2 + 72; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l1 = unpack('V', $__astroCompiler_M, $t80)[1];
do {
$t81 = ($l3 === 0);
if ($t81) { break 1; }
do {
$t82 = $l2 + 76; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = ($l1 !== (unpack('V', $__astroCompiler_M, $t82)[1]));
if ($t83) { break 1; }
C7217::f7217(($l2 + 68) & 0xFFFFFFFF);
$t84 = $l2 + 72; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l1 = unpack('V', $__astroCompiler_M, $t84)[1];
} while (false);
do {
$t85 = $l2 + 68; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l3 = unpack('V', $__astroCompiler_M, $t85)[1];
$l1 = ($l1 - $l3) & 0xFFFFFFFF;
$t86 = ($l1 === 0);
if ($t86) { break 1; }
__copy($__astroCompiler_M, ($l3 + 1) & 0xFFFFFFFF, $l3, $l1);
} while (false);
$t87 = $l2 + 68; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = (unpack('V', $__astroCompiler_M, $t87)[1]); $t89 = 95; if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255);
$t90 = $l2 + 72; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l1 = ((unpack('V', $__astroCompiler_M, $t90)[1]) + 1) & 0xFFFFFFFF;
$t91 = $l2 + 72; $t92 = $l1; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
$t93 = $l2 + 68; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l3 = unpack('V', $__astroCompiler_M, $t93)[1];
$l1 = ($l1 - $l3) & 0xFFFFFFFF;
$t94 = C1098::f1098($l3, $l1);
$t95 = $l2 + 52; $t96 = $t94; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 48; $t98 = $l1; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l2 + 44; $t100 = $l3; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
break 10;
} while (false);
do {
$t101 = $l2 + 72; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l1 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = $l2 + 76; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = ($l1 !== (unpack('V', $__astroCompiler_M, $t102)[1]));
if ($t103) { break 1; }
C7217::f7217(($l2 + 68) & 0xFFFFFFFF);
$t104 = $l2 + 72; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l1 = unpack('V', $__astroCompiler_M, $t104)[1];
} while (false);
$t105 = $l1; $t106 = 95; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255);
$t107 = $l2 + 72; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = $l2 + 72; $t109 = ((unpack('V', $__astroCompiler_M, $t107)[1]) + 1) & 0xFFFFFFFF; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t110 = ($l1 > 127);
if ($t110) { break 1; }
$l3 = 1;
$t111 = $l1 + 1173440; if ($t111 < 0 || $t111 + 1 > $__astroCompiler_N) __oob($t111);
$t112 = (((ord($__astroCompiler_M[$t111])) & 2) === 0);
if ($t112) { continue 2; }
$t113 = $l4 & 1;
if ($t113) { break 3; }
do {
$t114 = $l2 + 72; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l3 = unpack('V', $__astroCompiler_M, $t114)[1];
$t115 = $l2 + 76; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$t116 = ($l3 !== (unpack('V', $__astroCompiler_M, $t115)[1]));
if ($t116) { break 1; }
C7217::f7217(($l2 + 68) & 0xFFFFFFFF);
$t117 = $l2 + 72; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l3 = unpack('V', $__astroCompiler_M, $t117)[1];
} while (false);
$t118 = $l3; $t119 = $l1; if ($t118 < 0 || $t118 + 1 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255);
$t120 = $l2 + 72; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$t121 = $l2 + 72; $t122 = ((unpack('V', $__astroCompiler_M, $t120)[1]) + 1) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
continue 4;
} while (false);
do {
$t123 = (($l1 & 2097150) === 8204);
if ($t123) { break 1; }
$l3 = 1;
$t124 = ((($l1 > 918015)) ? 1078976 : ((($l1 >> (9 & 31)) + 1184576) & 0xFFFFFFFF)); if ($t124 < 0 || $t124 + 1 > $__astroCompiler_N) __oob($t124);
$t125 = (((((ord($__astroCompiler_M[$t124])) << (5 & 31)) & 0xFFFFFFFF) + (($l1 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1186560; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$t126 = ((((ord($__astroCompiler_M[$t125])) >> (($l1 & 7) & 31)) & 1) === 0);
if ($t126) { continue 2; }
} while (false);
break;
}
$t127 = $l4 & 1;
if ($t127) { break 1; }
$t128 = $l2 + 92; $t129 = 0; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
C2531::f2531(($l2 + 8) & 0xFFFFFFFF, $l1, ($l2 + 92) & 0xFFFFFFFF);
$t130 = $l2 + 8; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l4 = unpack('V', $__astroCompiler_M, $t130)[1];
do {
$t131 = $l2 + 76; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$t132 = $l2 + 72; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l3 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = $l2 + 12; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l1 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = ((((unpack('V', $__astroCompiler_M, $t131)[1]) - $l3) & 0xFFFFFFFF) >= $l1);
if ($t134) { break 1; }
C7213::f7213(($l2 + 68) & 0xFFFFFFFF, $l1);
$t135 = $l2 + 72; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l3 = unpack('V', $__astroCompiler_M, $t135)[1];
} while (false);
do {
$t136 = ($l1 === 0);
if ($t136) { break 1; }
__copy($__astroCompiler_M, $l3, $l4, $l1);
} while (false);
$t137 = $l2 + 72; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$t138 = $l2 + 72; $t139 = ((unpack('V', $__astroCompiler_M, $t137)[1]) + $l1) & 0xFFFFFFFF; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
continue 2;
} while (false);
do {
$l1 = (((($l1 + 4294967199) & 0xFFFFFFFF) < 26)) ? ($l1 & 95) : $l1;
$t140 = ($l1 < 128);
if ($t140) { break 1; }
$t141 = $l2 + 92; $t142 = 0; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
C2531::f2531($l2, $l1, ($l2 + 92) & 0xFFFFFFFF);
$t143 = $l2; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$l4 = unpack('V', $__astroCompiler_M, $t143)[1];
do {
$t144 = $l2 + 76; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = $l2 + 72; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l3 = unpack('V', $__astroCompiler_M, $t145)[1];
$t146 = $l2 + 4; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$l1 = unpack('V', $__astroCompiler_M, $t146)[1];
$t147 = ((((unpack('V', $__astroCompiler_M, $t144)[1]) - $l3) & 0xFFFFFFFF) >= $l1);
if ($t147) { break 1; }
C7213::f7213(($l2 + 68) & 0xFFFFFFFF, $l1);
$t148 = $l2 + 72; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l3 = unpack('V', $__astroCompiler_M, $t148)[1];
} while (false);
do {
$t149 = ($l1 === 0);
if ($t149) { break 1; }
__copy($__astroCompiler_M, $l3, $l4, $l1);
} while (false);
$t150 = $l2 + 72; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$t151 = $l2 + 72; $t152 = ((unpack('V', $__astroCompiler_M, $t150)[1]) + $l1) & 0xFFFFFFFF; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
continue 2;
} while (false);
do {
$t153 = $l2 + 72; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l3 = unpack('V', $__astroCompiler_M, $t153)[1];
$t154 = $l2 + 76; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$t155 = ($l3 !== (unpack('V', $__astroCompiler_M, $t154)[1]));
if ($t155) { break 1; }
C7217::f7217(($l2 + 68) & 0xFFFFFFFF);
$t156 = $l2 + 72; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$l3 = unpack('V', $__astroCompiler_M, $t156)[1];
} while (false);
$t157 = $l3; $t158 = $l1; if ($t157 < 0 || $t157 + 1 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255);
$t159 = $l2 + 72; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$t160 = $l2 + 72; $t161 = ((unpack('V', $__astroCompiler_M, $t159)[1]) + 1) & 0xFFFFFFFF; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255); $__astroCompiler_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroCompiler_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroCompiler_M[$t160 + 3] = chr(($t161 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t162 = $l2 + 60; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$l1 = unpack('V', $__astroCompiler_M, $t162)[1];
$t163 = $l2 + 64; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$l3 = unpack('V', $__astroCompiler_M, $t163)[1];
$t164 = C1098::f1098($l1, $l3);
$t165 = $l2 + 52; $t166 = $t164; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l2 + 48; $t168 = $l3; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l2 + 44; $t170 = $l1; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
break 3;
} while (false);
$t171 = $l0; $t172 = 0; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
break 4;
} while (false);
C2507::f2507(($l2 + 44) & 0xFFFFFFFF, 1099716, 1, $l5);
} while (false);
C1510::f1510(($l2 + 56) & 0xFFFFFFFF);
$t173 = $l2 + 52; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$t174 = $l0 + 8; $t175 = unpack('V', $__astroCompiler_M, $t173)[1]; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l2 + 44; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l0; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
break 2;
} while (false);
$t179 = $l0; $t180 = 0; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
