<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10462 {
public static function f10462($l0, $l1, $l2, $l3, $l4) {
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
$l12 = 0;
$l13 = 0;
$l5 = ($__astroCompiler_G0 - 400) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 32; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 28; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5 + 56; $t5 = 2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l5 + 36; $t7 = 4294967294; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 48; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l5 + 60; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l5 + 64; $t13 = ($l5 + 36) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l6 = ($l5 + 72) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C10463::f10463(($l5 + 68) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF);
$t14 = $l5 + 68; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l7 + 3) & 0xFFFFFFFF;
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { continue 1; } else { break 3; }
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 4294967294;
do {
$t16 = $l5 + 64; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l8 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = ($l8 === 4294967294);
if ($t18) { break 1; }
$l7 = 4294967295;
do {
$t19 = ($l8 !== 4294967295);
if ($t19) { break 1; }
break 2;
} while (false);
C10464::f10464(($l5 + 124) & 0xFFFFFFFF, $l6);
$t20 = $l5 + 128; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l11 = unpack('P', $__astroCompiler_M, $t20)[1];
$t21 = $l5 + 124; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l7 = unpack('V', $__astroCompiler_M, $t21)[1];
} while (false);
$t22 = $l5 + 60; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C7511::f7511(($l5 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t22)[1]);
$t23 = $l5 + 124; $t24 = 22; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l5 + 16; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l5 + 152; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = ($l7 !== 4294967294);
if ($t28) { break 2; }
$t29 = $l5 + 156; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 36; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l5 + 148; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 28; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l5 + 140; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 20; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l0; $t39 = 98784247806; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
break 3;
} while (false);
$t40 = $l0 + 4; $t41 = $l7; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0; $t43 = 4294967294; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l6 + 24; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 32; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l6 + 16; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 24; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l6 + 8; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 16; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l6; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 8; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
break 2;
} while (false);
C7408::f7408(($l5 + 124) & 0xFFFFFFFF);
$t56 = $l5 + 116; $t57 = $l11; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l5 + 112; $t59 = $l7; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l6 + 20; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$l8 = ord($__astroCompiler_M[$t60]);
$t61 = $l5 + 60; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
C7511::f7511(($l5 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t61)[1]);
$t62 = $l5 + 124; $t63 = 22; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l5 + 8; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l5 + 152; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
do {
do {
$t67 = ($l8 !== 2);
if ($t67) { break 1; }
$t68 = $l5 + 152; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 32; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l5 + 145; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 25; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l5 + 137; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 17; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l5 + 129; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 9; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l0; $t81 = 98784247806; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
break 2;
} while (false);
$l9 = 4294967295;
C7408::f7408(($l5 + 124) & 0xFFFFFFFF);
$t82 = $l6 + 12; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l10 = unpack('V', $__astroCompiler_M, $t82)[1];
do {
do {
do {
$t83 = ($l7 !== 4294967295);
if ($t83) { break 1; }
do {
$t84 = $l10;
if ($t84) { break 1; }
break 3;
} while (false);
$t85 = $l6 + 16; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
C11448::f11448(($l5 + 124) & 0xFFFFFFFF, $l10, unpack('V', $__astroCompiler_M, $t85)[1]);
$t86 = $l5 + 220; $t87 = 65280; if ($t86 < 0 || $t86 + 2 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255);
$t88 = $l5 + 216; $t89 = ($l5 + 124) & 0xFFFFFFFF; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
do {
do {
$t90 = C7580::f7580(($l5 + 216) & 0xFFFFFFFF);
$t91 = ($t90 === 0);
if ($t91) { break 1; }
$l9 = 38;
$l6 = 4;
$l7 = 0;
$l3 = 0;
break 2;
} while (false);
C10465::f10465(($l5 + 280) & 0xFFFFFFFF, ($l5 + 112) & 0xFFFFFFFF, ($l5 + 216) & 0xFFFFFFFF);
$l10 = ($l5 + 296) & 0xFFFFFFFF;
$t92 = $l5 + 292; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l3 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l5 + 288; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l6 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l5 + 284; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l7 = unpack('V', $__astroCompiler_M, $t94)[1];
do {
$t95 = $l5 + 280; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l9 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = ($l9 !== 4294967295);
if ($t96) { break 1; }
$t97 = $l10 + 16; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$l11 = unpack('P', $__astroCompiler_M, $t97)[1];
$t98 = $l5 + 240; $t99 = $l11; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l10 + 8; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$l12 = unpack('P', $__astroCompiler_M, $t100)[1];
$t101 = $l5 + 232; $t102 = $l12; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l10; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$l13 = unpack('P', $__astroCompiler_M, $t103)[1];
$t104 = $l5 + 224; $t105 = $l13; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l0 + 32; $t107 = $l11; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l0 + 24; $t109 = $l12; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l0 + 16; $t111 = $l13; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l0 + 12; $t113 = $l3; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 8; $t115 = $l6; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0 + 4; $t117 = $l7; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l0; $t119 = 4294967294; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
C7415::f7415(($l5 + 124) & 0xFFFFFFFF);
break 6;
} while (false);
__copy($__astroCompiler_M, ($l5 + 224) & 0xFFFFFFFF, $l10, 52);
__copy($__astroCompiler_M, ($l5 + 348) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF, 52);
} while (false);
C7415::f7415(($l5 + 124) & 0xFFFFFFFF);
break 2;
} while (false);
$t120 = $l6 + 16; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l7 = unpack('V', $__astroCompiler_M, $t120)[1];
C7511::f7511($l5, $l3);
$t121 = $l5 + 124; $t122 = 22; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l5; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l5 + 152; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = ($l10 === 0);
if ($t126) { break 2; }
C7408::f7408(($l5 + 124) & 0xFFFFFFFF);
C11448::f11448(($l5 + 124) & 0xFFFFFFFF, $l10, $l7);
$t127 = $l5 + 220; $t128 = 65280; if ($t127 < 0 || $t127 + 2 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255);
$t129 = $l5 + 216; $t130 = ($l5 + 124) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
C10465::f10465(($l5 + 280) & 0xFFFFFFFF, ($l5 + 112) & 0xFFFFFFFF, ($l5 + 216) & 0xFFFFFFFF);
$l10 = ($l5 + 296) & 0xFFFFFFFF;
$t131 = $l5 + 292; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l3 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l5 + 288; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l6 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = $l5 + 284; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l7 = unpack('V', $__astroCompiler_M, $t133)[1];
do {
$t134 = $l5 + 280; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l9 = unpack('V', $__astroCompiler_M, $t134)[1];
$t135 = ($l9 !== 4294967295);
if ($t135) { break 1; }
$t136 = $l10 + 16; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$l11 = unpack('P', $__astroCompiler_M, $t136)[1];
$t137 = $l5 + 240; $t138 = $l11; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
$t139 = $l10 + 8; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
$l12 = unpack('P', $__astroCompiler_M, $t139)[1];
$t140 = $l5 + 232; $t141 = $l12; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
__st64($__astroCompiler_M, $t140, $t141);
$t142 = $l10; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
$l13 = unpack('P', $__astroCompiler_M, $t142)[1];
$t143 = $l5 + 224; $t144 = $l13; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l0 + 32; $t146 = $l11; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__st64($__astroCompiler_M, $t145, $t146);
$t147 = $l0 + 24; $t148 = $l12; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
__st64($__astroCompiler_M, $t147, $t148);
$t149 = $l0 + 16; $t150 = $l13; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l0 + 12; $t152 = $l3; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l0 + 8; $t154 = $l6; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l0 + 4; $t156 = $l7; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l0; $t158 = 4294967294; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
C7415::f7415(($l5 + 124) & 0xFFFFFFFF);
break 4;
} while (false);
__copy($__astroCompiler_M, ($l5 + 224) & 0xFFFFFFFF, $l10, 52);
__copy($__astroCompiler_M, ($l5 + 348) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF, 52);
C7415::f7415(($l5 + 124) & 0xFFFFFFFF);
} while (false);
$t159 = $l5 + 120; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 76; $t161 = unpack('V', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255); $__astroCompiler_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroCompiler_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroCompiler_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l5 + 112; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 68; $t164 = unpack('P', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
__st64($__astroCompiler_M, $t163, $t164);
$t165 = $l0 + 12; $t166 = $l3; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l0 + 8; $t168 = $l6; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l0 + 4; $t170 = $l7; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l0; $t172 = $l9; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
__copy($__astroCompiler_M, ($l0 + 16) & 0xFFFFFFFF, ($l5 + 348) & 0xFFFFFFFF, 52);
$t173 = $l0 + 84; $t174 = $l2; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l0 + 80; $t176 = $l1; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l0 + 100; $t178 = $l8; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255);
$t179 = $l4; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$t180 = $l0 + 88; $t181 = unpack('P', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
__st64($__astroCompiler_M, $t180, $t181);
$t182 = $l4 + 8; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$t183 = $l0 + 96; $t184 = unpack('V', $__astroCompiler_M, $t182)[1]; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
C9320::f9320(($l5 + 36) & 0xFFFFFFFF);
break 4;
} while (false);
$t185 = $l5 + 152; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
$t186 = $l0 + 32; $t187 = unpack('P', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
__st64($__astroCompiler_M, $t186, $t187);
$t188 = $l5 + 144; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
$t189 = $l0 + 24; $t190 = unpack('P', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__st64($__astroCompiler_M, $t189, $t190);
$t191 = $l5 + 136; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l0 + 16; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l0; $t195 = 98784247806; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
__st64($__astroCompiler_M, $t194, $t195);
} while (false);
C9321::f9321(($l5 + 112) & 0xFFFFFFFF);
} while (false);
C9320::f9320(($l5 + 36) & 0xFFFFFFFF);
C7468::f7468(($l5 + 28) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l5 + 400) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
