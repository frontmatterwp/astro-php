<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3257 {
public static function f3257($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 40);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 48; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 1);
if ($t4) { break 1; }
do {
$t5 = $l0; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ord($__astroCompiler_M[$t5]);
if ($t6) { break 1; }
$t7 = $l2 + 340; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]); if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$t9 = ((((((ord($__astroCompiler_M[$t8]) | (ord($__astroCompiler_M[$t8 + 1]) << 8))) + 4294967134) & 0xFFFFFFFF) & 65535) <= 3);
if ($t9) { break 1; }
$l5 = ($l2 + 224) & 0xFFFFFFFF;
$t10 = C2561::f2561(($l4 + 8) & 0xFFFFFFFF);
C5705::f5705(($l3 + 88) & 0xFFFFFFFF, $l5, $t10);
$t11 = C2612::f2612(($l3 + 88) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = $l2 + 308; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l4 + 24; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l3 + 96; $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4 + 16; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l3 + 88; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
C5669::f5669($l5, $l1, ($l3 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
$t20 = $l2 + 352; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 16; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l3 + 96; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l4 + 24; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l3 + 104; $t26 = unpack('V', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 28; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l3 + 108; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l4 + 8; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 88; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = C1020::f1020($l5, ($l3 + 88) & 0xFFFFFFFF);
$l5 = $t33;
$t34 = $l4 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l6 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l7 = unpack('V', $__astroCompiler_M, $t35)[1];
$l8 = ($l2 + 224) & 0xFFFFFFFF;
$t36 = C2561::f2561(($l4 + 8) & 0xFFFFFFFF);
$t37 = C2562::f2562($l8, $t36);
$l9 = $t37;
$t38 = $l9; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l10 = (unpack('V', $__astroCompiler_M, $t38)[1]) & 4294967231;
do {
do {
do {
do {
$t39 = $l4 + 36; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = ord($__astroCompiler_M[$t39]);
if ($t40 === 0) { break 3; } elseif ($t40 === 1) { break 1; } elseif ($t40 === 2) { break 2; } else { break 3; }
} while (false);
$t41 = $l9; $t42 = $l10 | 1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l4 + 40; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l4 + 8; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l3 + 52; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l4 + 16; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 60; $t49 = unpack('V', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l4 + 20; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l3 + 64; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l4; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l3 + 44; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = C1091::f1091(($l3 + 44) & 0xFFFFFFFF);
$t57 = C2845::f2845($l8, $t56);
$t58 = $t57 + 12; $t59 = 1; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$l0 = 7;
$l4 = 0;
$t60 = C1019::f1019($l2, ($l3 + 44) & 0xFFFFFFFF);
$l9 = $t60;
break 3;
} while (false);
$t61 = $l9; $t62 = $l10 | 1; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2 + 352; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l0 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = $l4 + 40; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l4 = unpack('V', $__astroCompiler_M, $t64)[1];
C2868::f2868(($l3 + 32) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, $l2);
$t65 = $l3 + 36; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l9 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = $l3 + 32; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$l10 = ord($__astroCompiler_M[$t66]);
$t67 = $l4 + 24; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l3 + 96; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l4 + 32; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l3 + 104; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l4 + 16; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l3 + 88; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$l4 = 0;
C2472::f2472(($l3 + 24) & 0xFFFFFFFF, $l0, 0, 0, $l10, $l9, ($l3 + 88) & 0xFFFFFFFF, 0);
$t76 = $l3 + 28; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l9 = unpack('V', $__astroCompiler_M, $t76)[1];
$l0 = 49;
break 2;
} while (false);
$t77 = $l9; $t78 = $l10 | 6; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
do {
$t79 = $l0 + 1; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$t80 = ((ord($__astroCompiler_M[$t79])) !== 1);
if ($t80) { break 1; }
$t81 = C7057::f7057(1109146, 67);
$t82 = C6882::f6882($t81, 1109213, 134);
$t83 = C6877::f6877($t82, $l7, $l6);
$t84 = C1210::f1210($t83, 1109349);
C2690::f2690($l2, $t84);
} while (false);
$t85 = $l2 + 352; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
C2507::f2507(($l3 + 72) & 0xFFFFFFFF, 1098994, 7, unpack('V', $__astroCompiler_M, $t85)[1]);
$t86 = $l2 + 308; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l0 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = $l3 + 80; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l3 + 96; $t89 = unpack('V', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l3 + 72; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l3 + 88; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = C5774::f5774($l8, $l0, ($l3 + 88) & 0xFFFFFFFF);
C2508::f2508(($l3 + 16) & 0xFFFFFFFF, $l2, 0, 0, ($l3 + 72) & 0xFFFFFFFF, $t93, 1);
$t94 = $l3 + 20; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l9 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = $l2 + 352; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l0 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = $l4 + 40; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
C3016::f3016(($l3 + 88) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t96)[1]) + 8) & 0xFFFFFFFF);
$t97 = C1157::f1157($l0, ($l3 + 88) & 0xFFFFFFFF);
C1154::f1154(($l3 + 88) & 0xFFFFFFFF, $l0, 5, $t97);
$t98 = $l2 + 352; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
C1096::f1096(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t98)[1], 0, 0, 7, $l9, ($l3 + 88) & 0xFFFFFFFF);
$t99 = $l3 + 12; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l9 = unpack('V', $__astroCompiler_M, $t99)[1];
$l0 = 15;
$l4 = 2;
} while (false);
$t100 = $l2 + 352; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l10 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = $l3 + 96; $t102 = 0; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255);
$t103 = $l3 + 88; $t104 = 0; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l3 + 121; $t106 = 0; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255);
$t107 = $l3 + 120; $t108 = $l4; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
$t109 = $l3 + 116; $t110 = 4294967295; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l3 + 112; $t112 = $l9; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l3 + 108; $t114 = $l0; if ($t113 < 0 || $t113 + 1 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255);
$t115 = $l3 + 104; $t116 = 0; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l3 + 100; $t118 = $l5; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
C1153::f1153(($l3 + 72) & 0xFFFFFFFF, $l10, ($l3 + 88) & 0xFFFFFFFF);
$t119 = $l2 + 352; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = C2509::f2509(unpack('V', $__astroCompiler_M, $t119)[1], 0, 0, $l4, ($l3 + 72) & 0xFFFFFFFF);
$t121 = $l1 + 4; $t122 = $t120; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l1; $t124 = 32; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
