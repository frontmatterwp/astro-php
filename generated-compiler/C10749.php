<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10749 {
public static function f10749($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9028::f9028($l3);
$t1 = $l3 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 28; $t3 = ord($__astroCompiler_M[$t1]); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 24; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 20; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l2 + 16; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
C11462::f11462(($l2 + 72) & 0xFFFFFFFF, $l3);
do {
$t11 = C10456::f10456(($l2 + 72) & 0xFFFFFFFF);
$l4 = $t11;
$t12 = $l4;
if ($t12) { break 1; }
$t13 = $l0; $t14 = 4294967293; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 3;
} while (false);
do {
$t15 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
$l5 = (($l5 > 1)) ? (($l5 + 4294967294) & 0xFFFFFFFF) : 9;
$t16 = ($l5 > 30);
if ($t16) { break 1; }
$t17 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 1073753088;
if ($t17) { continue 2; }
} while (false);
break;
}
do {
do {
do {
do {
$t18 = $l5;
if ($t18 === 0) { break 3; } elseif ($t18 === 1) { break 2; } else { break 1; }
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
break 3;
} while (false);
C7514::f7514(($l2 + 8) & 0xFFFFFFFF, ($l4 + 4) & 0xFFFFFFFF);
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C9698::f9698($l0, ($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1], $l3, unpack('V', $__astroCompiler_M, $t22)[1]);
break 3;
} while (false);
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l5 + 37; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) === 0);
if ($t25) { break 1; }
C7514::f7514($l2, ($l4 + 4) & 0xFFFFFFFF);
$t26 = $l2; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('P', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 68; $t28 = ($l1 + 4) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 76; $t30 = $l6; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l2 + 84; $t32 = ($l2 + 16) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 72; $t34 = ($l2 + 68) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C9734::f9734(($l2 + 32) & 0xFFFFFFFF, $l3, 4, 1, ($l2 + 72) & 0xFFFFFFFF);
do {
do {
$t35 = $l2 + 32; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l3 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l3 !== 4294967294);
if ($t36) { break 1; }
break 2;
} while (false);
$t37 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l4 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l2 + 28; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = $l4 + 5; $t40 = ord($__astroCompiler_M[$t38]); if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
$t41 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l4 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l2 + 16; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l4 + 20; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 20; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l4 + 24; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
C9722::f9722(($l2 + 72) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t48)[1], unpack('V', $__astroCompiler_M, $t49)[1], 1);
do {
$t50 = $l2 + 72; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = ((unpack('V', $__astroCompiler_M, $t50)[1]) !== 4294967294);
if ($t51) { break 1; }
$t52 = $l0; $t53 = 4294967294; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
C7435::f7435(($l2 + 32) & 0xFFFFFFFF);
break 4;
} while (false);
C7435::f7435(($l2 + 72) & 0xFFFFFFFF);
$t54 = $l2 + 36; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l2 + 72; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l2 + 44; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l2 + 80; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l2 + 52; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l2 + 88; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l2 + 60; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l2 + 96; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = (unpack('V', $__astroCompiler_M, $t66)[1]); if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l4 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l4 + 12; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l2 + 16; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l1 = unpack('V', $__astroCompiler_M, $t69)[1];
$l5 = ((unpack('V', $__astroCompiler_M, $t68)[1]) + $l1) & 0xFFFFFFFF;
$t70 = $l4 + 20; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l4 = ((unpack('V', $__astroCompiler_M, $t70)[1]) - $l1) & 0xFFFFFFFF;
} while (false);
$t71 = $l0; $t72 = $l3; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l2 + 72; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 4; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l2 + 80; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 12; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l2 + 88; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 20; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l2 + 96; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 28; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l0 + 40; $t86 = $l4; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l0 + 36; $t88 = $l5; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
break 2;
} while (false);
$t89 = $l2 + 28; if ($t89 < 0 || $t89 + 1 > $__astroCompiler_N) __oob($t89);
$t90 = $l3 + 5; $t91 = ord($__astroCompiler_M[$t89]); if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255);
$t92 = $l3; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l4 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l2 + 16; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = $l4 + 20; $t95 = unpack('V', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l2 + 20; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l4 + 24; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l5 + 37; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
C9722::f9722(($l2 + 108) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, $l3, $l5, ord($__astroCompiler_M[$t99]));
do {
do {
$t100 = $l2 + 108; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l4 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = ($l4 !== 4294967294);
if ($t101) { break 1; }
break 2;
} while (false);
$t102 = $l2 + 112; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l2 + 72; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l2 + 120; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l2 + 80; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l2 + 128; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l2 + 88; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l2 + 136; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l2 + 96; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l3; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l5 = unpack('V', $__astroCompiler_M, $t114)[1];
$t115 = $l5 + 12; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$t116 = $l2 + 16; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l1 = unpack('V', $__astroCompiler_M, $t116)[1];
$l3 = ((unpack('V', $__astroCompiler_M, $t115)[1]) + $l1) & 0xFFFFFFFF;
$t117 = $l5 + 20; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l5 = ((unpack('V', $__astroCompiler_M, $t117)[1]) - $l1) & 0xFFFFFFFF;
} while (false);
$t118 = $l0; $t119 = $l4; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l2 + 72; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 4; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
$t123 = $l2 + 80; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l0 + 12; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l2 + 88; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$t127 = $l0 + 20; $t128 = unpack('P', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$t129 = $l2 + 96; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
$t130 = $l0 + 28; $t131 = unpack('P', $__astroCompiler_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
__st64($__astroCompiler_M, $t130, $t131);
$t132 = $l0 + 40; $t133 = $l5; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l0 + 36; $t135 = $l3; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
