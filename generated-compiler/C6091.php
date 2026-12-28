<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6091 {
public static function f6091($l0, $l1, $l2) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l3 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = (((unpack('V', $__astroCompiler_M, $t1)[1]) === 4294967294)) ? (unpack('V', $__astroCompiler_M, $t0)[1]) : $l1;
$t2 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l5 < 129);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l6 > 64);
if ($t9) { break 2; }
} while (false);
C5994::f5994(($l3 + 88) & 0xFFFFFFFF, $l1);
C6039::f6039(($l3 + 40) & 0xFFFFFFFF, $l2);
$t10 = $l3 + 44; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
$l1 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t11 = ($l7 === 0);
if ($t11) { break 2; }
$l2 = ($l7 + 4294967294) & 0xFFFFFFFF;
$t12 = ($l7 !== 1);
if ($t12) { break 3; }
C11779::f11779($l2, 1, 1156048);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l3 + 76) & 0xFFFFFFFF;
C6015::f6015(($l3 + 120) & 0xFFFFFFFF, $l4);
$l5 = __clz32($l5);
$t13 = (2 << (($l5 ^ 31) & 31)) & 0xFFFFFFFF;
$l5 = 2147483648 >> ($l5 & 31);
$l5 = (($l6 > $l5)) ? $t13 : $l5;
C6092::f6092(($l3 + 64) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l5);
$t14 = $l3 + 72; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l3 + 56; $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 64; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l3 + 48; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
do {
do {
$t20 = C6057::f6057(($l3 + 48) & 0xFFFFFFFF, $l2);
$t21 = $t20;
if ($t21) { break 1; }
$t22 = $l3 + 72; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 96; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 64; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l3 + 88; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l8 + 8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l3 + 112; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l8; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l3 + 104; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
C6015::f6015(($l3 + 120) & 0xFFFFFFFF, $l2);
C6093::f6093($l0, ($l3 + 88) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l5);
break 2;
} while (false);
C6015::f6015(($l3 + 88) & 0xFFFFFFFF, $l4);
C6015::f6015(($l3 + 104) & 0xFFFFFFFF, $l2);
$t34 = 0 + 1154780; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 128; $t36 = unpack('V', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = 0 + 1154772; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l3 + 120; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
C6093::f6093($l0, ($l3 + 120) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, ($l5 << (1 & 31)) & 0xFFFFFFFF);
C5974::f5974($l8);
C5974::f5974(($l3 + 64) & 0xFFFFFFFF);
} while (false);
C5983::f5983($l1);
break 3;
} while (false);
C11779::f11779($l1, 0, 1156032);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l3 + 40; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l9 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = (($l9 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l10 = unpack('V', $__astroCompiler_M, $t41)[1];
$l1 = ($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
$t42 = $l3 + 88; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ((unpack('V', $__astroCompiler_M, $t42)[1]) === 4294967295);
if ($t43) { break 1; }
$t44 = $l3 + 96; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l2 = unpack('V', $__astroCompiler_M, $t44)[1];
break 2;
} while (false);
$t45 = $l3 + 92; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l2 = unpack('V', $__astroCompiler_M, $t45)[1];
} while (false);
$t46 = $l1; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l16 = unpack('V', $__astroCompiler_M, $t46)[1];
$l11 = ((($l2 - $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
C5986::f5986(($l3 + 104) & 0xFFFFFFFF, 0, $l11);
$l17 = $l10;
$l18 = $l17 << (32 & 63);
$l12 = ((($l3 + 104) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = ((($l3 + 88) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t47 = ($l11 === 0);
if ($t47) { break 1; }
$t48 = C6025::f6025(($l3 + 88) & 0xFFFFFFFF);
$l1 = $t48;
$t49 = ($l1 === 0);
if ($t49) { break 4; }
do {
$t50 = $l3 + 88; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = ((unpack('V', $__astroCompiler_M, $t50)[1]) !== 4294967295);
if ($t51) { break 1; }
$t52 = $l3 + 92; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l2 = unpack('V', $__astroCompiler_M, $t52)[1];
$l4 = $l2 | 4294967294;
break 10;
} while (false);
$t53 = $l3 + 96; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l2 = unpack('V', $__astroCompiler_M, $t53)[1];
$l4 = ($l2 + 4294967294) & 0xFFFFFFFF;
$t54 = ($l2 <= 1);
if ($t54) { break 9; }
$t55 = $l1; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l1 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 92; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = (((unpack('V', $__astroCompiler_M, $t56)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l19 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = ($l14 < $l10);
if ($t58) { break 2; }
$l20 = __add64($l1, $l14);
$l6 = 4294967295;
break 3;
} while (false);
do {
do {
$t59 = $l14;
if ($t59) { break 1; }
C6032::f6032(($l3 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
C6026::f6026(($l3 + 88) & 0xFFFFFFFF, $l14);
C6029::f6029(($l3 + 88) & 0xFFFFFFFF);
} while (false);
C6032::f6032(($l3 + 104) & 0xFFFFFFFF);
$t60 = $l3 + 112; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 8; $t62 = unpack('V', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 104; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l3 + 88; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 12; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l3 + 96; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 20; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
break 7;
} while (false);
C6094::f6094(($l3 + 32) & 0xFFFFFFFF, $l14, $l1, $l10);
$t72 = $l3 + 36; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l20 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l3 + 32; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l6 = unpack('V', $__astroCompiler_M, $t73)[1];
} while (false);
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l19 = ($l20 << (32 & 63)) | $l19;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t74 = __ltu64(4294967295, $l20);
if ($t74) { break 1; }
$t75 = __ltu64($l19, (__mul64($l6, $l16)));
if ($t75) { break 2; }
} while (false);
$l4 = 4294967295;
$t76 = $l3 + 92; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l1 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l3 + 88; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l2 = (int)(((unpack('V', $__astroCompiler_M, $t77)[1]) === 4294967295));
$t78 = $l3 + 96; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
C6055::f6055(($l3 + 24) & 0xFFFFFFFF, $l11, ($l2) ? (($l1 & 1) ? $l13 : 4) : $l1, ($l2) ? $l1 : (unpack('V', $__astroCompiler_M, $t78)[1]), 1156096);
$t79 = $l3 + 24; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l1 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l3 + 28; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
C6006::f6006(($l3 + 120) & 0xFFFFFFFF, $l1, ($l1 + (((unpack('V', $__astroCompiler_M, $t80)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l9, $l7);
$t81 = $l3 + 140; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l1 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l3 + 136; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l5 = unpack('V', $__astroCompiler_M, $t82)[1];
$l2 = ($l1 - $l5) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? 0 : $l2;
$l1 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t83 = $l3 + 128; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l8 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l3 + 120; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l15 = unpack('V', $__astroCompiler_M, $t84)[1];
$l19 = $l6;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t85 = ($l2 === 0);
if ($t85) { break 2; }
$l5 = ($l15 + $l1) & 0xFFFFFFFF;
$t86 = $l5; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = (($l8 + $l1) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l20 = __add64((__sub64((__add64($l4, (unpack('V', $__astroCompiler_M, $t86)[1]))), (__mul64($l19, (unpack('V', $__astroCompiler_M, $t87)[1]))))), -8589934591);
$t88 = $l5; $t89 = $l20; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$l4 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t90 = ($l14 >= ($l4 ^ 4294967295));
if ($t90) { break 1; }
$t91 = $l3 + 92; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l1 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = $l3 + 88; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l2 = (int)(((unpack('V', $__astroCompiler_M, $t92)[1]) === 4294967295));
$t93 = $l3 + 96; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
C6055::f6055(($l3 + 16) & 0xFFFFFFFF, $l11, ($l2) ? (($l1 & 1) ? $l13 : 4) : $l1, ($l2) ? $l1 : (unpack('V', $__astroCompiler_M, $t93)[1]), 1156112);
$t94 = $l3 + 16; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$t95 = $l3 + 20; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = C6080::f6080(unpack('V', $__astroCompiler_M, $t94)[1], unpack('V', $__astroCompiler_M, $t95)[1], $l9, $l7);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
do {
$t97 = $l3 + 104; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = ((unpack('V', $__astroCompiler_M, $t97)[1]) === 4294967295);
if ($t98) { break 1; }
$t99 = $l3 + 112; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l1 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = $l3 + 108; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l2 = unpack('V', $__astroCompiler_M, $t100)[1];
break 5;
} while (false);
$l1 = 1;
$l2 = $l12;
$t101 = $l3 + 108; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = ((unpack('V', $__astroCompiler_M, $t101)[1]) === 1);
if ($t102) { break 4; }
$l1 = 0;
break 6;
} while (false);
$l19 = __add64($l19, $l18);
$l20 = __add64($l20, $l17);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1156064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t103 = ($l11 >= $l1);
if ($t103) { break 2; }
$t104 = (($l2 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t105 = $l6; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
C6024::f6024(($l3 + 8) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF);
$t106 = $l3 + 12; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l14 = unpack('V', $__astroCompiler_M, $t106)[1];
$t107 = $l3 + 8; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = (unpack('V', $__astroCompiler_M, $t107)[1]) & 1;
if ($t108) { continue 1; }
break;
}
C11809::f11809(1156144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l11, $l1, 1156128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 144) & 0xFFFFFFFF;
return;
} while (false);
C11779::f11779($l4, $l2, 1156080);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
