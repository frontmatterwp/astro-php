<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9889 {
public static function f9889($l0, $l1) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 44; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
C10468::f10468(($l2 + 112) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 116; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l2 + 112; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l4 === 4294967295);
if ($t4) { break 1; }
$t5 = $l2 + 128; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 120; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 136; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 28; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0 + 8; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C9314::f9314(($l2 + 36) & 0xFFFFFFFF);
break 2;
} while (false);
C9199::f9199(($l2 + 24) & 0xFFFFFFFF, $l3);
$t20 = $l2 + 24; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 28; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C9825::f9825(($l2 + 36) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
$l4 = ((($l2 + 112) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l5 = ((($l2 + 80) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t22 = $l1 + 5; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l6 = ord($__astroCompiler_M[$t22]);
$t23 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l3 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l3 + 28; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l7 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l3 + 24; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l8 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l3 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l9 = unpack('V', $__astroCompiler_M, $t26)[1];
C7511::f7511(($l2 + 16) & 0xFFFFFFFF, $l1);
$t27 = $l2 + 20; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l10 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l2 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l11 = unpack('V', $__astroCompiler_M, $t28)[1];
C11435::f11435(($l2 + 112) & 0xFFFFFFFF, $l1);
$t29 = $l2 + 116; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l3 = unpack('V', $__astroCompiler_M, $t29)[1];
do {
do {
do {
do {
$t30 = $l2 + 112; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l12 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l12 === 4294967295);
if ($t31) { break 1; }
$t32 = $l4 + 16; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l5 + 16; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l4 + 8; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l5 + 8; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l4; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l5; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
break 2;
} while (false);
do {
$t41 = $l3; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = ((unpack('V', $__astroCompiler_M, $t41)[1]) !== 8);
if ($t42) { break 1; }
$t43 = $l3 + 4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = ((unpack('V', $__astroCompiler_M, $t43)[1]) !== 46);
if ($t44) { break 1; }
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t45 = $l2 + 12; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l10 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l2 + 8; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l11 = unpack('V', $__astroCompiler_M, $t46)[1];
C11435::f11435(($l2 + 112) & 0xFFFFFFFF, $l1);
$t47 = $l2 + 116; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l3 = unpack('V', $__astroCompiler_M, $t47)[1];
do {
$t48 = $l2 + 112; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l12 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l12 === 4294967295);
if ($t49) { break 1; }
$t50 = $l4 + 16; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l5 + 16; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l4 + 8; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l5 + 8; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l4; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l5; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
break 3;
} while (false);
$t59 = $l3; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = ((unpack('V', $__astroCompiler_M, $t59)[1]) !== 2);
if ($t60) { break 1; }
C9199::f9199($l2, ($l3 + 4) & 0xFFFFFFFF);
$t61 = $l2 + 80; $t62 = 4294967295; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l2 + 84; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
break 4;
} while (false);
C7582::f7582(($l2 + 80) & 0xFFFFFFFF, $l3);
$t66 = $l2 + 108; $t67 = $l10; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 104; $t69 = $l11; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 80; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = ((unpack('V', $__astroCompiler_M, $t70)[1]) === 4294967295);
if ($t71) { break 3; }
break 2;
} while (false);
$t72 = $l2 + 84; $t73 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 80; $t75 = $l12; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
} while (false);
$t76 = $l1 + 5; $t77 = $l6; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255);
$t78 = $l1; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l3 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l3 + 28; $t80 = $l7; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 24; $t82 = $l8; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 20; $t84 = $l9; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
$t85 = $l2 + 104; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l2 + 72; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l2 + 96; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l2 + 64; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l2 + 88; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l2 + 56; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l2 + 80; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$l13 = unpack('P', $__astroCompiler_M, $t94)[1];
$t95 = $l2 + 48; $t96 = $l13; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
do {
$t97 = ((($l13 & 0xFFFFFFFF)) !== 4294967295);
if ($t97) { break 1; }
$t98 = $l2 + 52; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = $l2 + 56; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
C9825::f9825(($l2 + 36) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t98)[1], unpack('V', $__astroCompiler_M, $t99)[1]);
continue 2;
} while (false);
break;
}
C9479::f9479(($l2 + 48) & 0xFFFFFFFF);
$t100 = $l2 + 44; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 12; $t102 = unpack('V', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l2 + 36; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 4; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l0; $t107 = 4294967294; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
