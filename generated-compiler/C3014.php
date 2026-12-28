<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3014 {
public static function f3014($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l18 = 0.0;
$l8 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
do {
$t0 = $l0 + 80; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 28; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 1);
if ($t2) { break 1; }
$l9 = ($l0 + 12) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = unpack('V', $__astroCompiler_M, $t3)[1];
if ($t4) { break 1; }
C2724::f2724(($l8 + 88) & 0xFFFFFFFF, $l7, 1);
$t5 = $l8 + 88; if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$t6 = (((ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8))) !== 136);
if ($t6) { break 2; }
do {
do {
$t7 = $l8 + 92; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l10 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l10 + 32; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 0);
if ($t9) { break 1; }
C3422::f3422(($l8 + 112) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
C1126::f1126(($l8 + 112) & 0xFFFFFFFF, $l7, 1096229, 7, 8);
} while (false);
$t10 = $l8 + 120; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l9 + 8; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l8 + 112; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l9; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
} while (false);
C1075::f1075(($l8 + 80) & 0xFFFFFFFF, $l9, $l7);
$t16 = $l8 + 84; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l9 = unpack('V', $__astroCompiler_M, $t16)[1];
do {
do {
$t17 = $l1;
if ($t17) { break 1; }
C3015::f3015(($l8 + 72) & 0xFFFFFFFF, $l9, $l7);
$t18 = $l8 + 76; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l9 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l8 + 72; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l1 = ord($__astroCompiler_M[$t19]);
break 2;
} while (false);
$l1 = 7;
} while (false);
do {
do {
do {
do {
do {
$t20 = $l2; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l10 = ord($__astroCompiler_M[$t20]);
$t21 = ($l10 + 4294967295) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 3; } elseif ($t21 === 2) { break 8; } elseif ($t21 === 3) { break 8; } elseif ($t21 === 4) { break 4; } elseif ($t21 === 5) { break 5; } else { break 1; }
} while (false);
do {
do {
$t22 = ($l10 + 4294967232) & 0xFFFFFFFF;
if ($t22 === 0) { break 1; } elseif ($t22 === 1) { break 2; } else { break 9; }
} while (false);
$t23 = $l7 + 352; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l10 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l2 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l2 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l8 + 112; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l2 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l8 + 120; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
C1106::f1106(($l8 + 56) & 0xFFFFFFFF, $l10, 0, 0, ($l8 + 112) & 0xFFFFFFFF);
$t31 = $l8 + 60; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l2 = unpack('V', $__astroCompiler_M, $t31)[1];
$l10 = 5;
break 9;
} while (false);
$l10 = 5;
$t32 = $l7 + 352; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = C1107::f1107(unpack('V', $__astroCompiler_M, $t32)[1], 1, 0);
$l2 = $t33;
break 8;
} while (false);
$l10 = 1;
$t34 = $l7 + 352; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C2783::f2783(unpack('V', $__astroCompiler_M, $t34)[1]);
$l2 = $t35;
break 7;
} while (false);
$t36 = $l2 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l2 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l2 + 28; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l11 = ord($__astroCompiler_M[$t37]);
$t38 = $l2 + 24; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l12 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l2 + 16; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l13 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$l18 = unpack('e', $__astroCompiler_M, $t40)[1];
$t41 = $l2 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l14 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l2; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l15 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l2 + 20; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l16 = unpack('V', $__astroCompiler_M, $t43)[1];
do {
do {
$t44 = $l7 + 352; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l17 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l17 + 8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l10 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l10 + 16; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l2 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = ($l2 < 32);
if ($t47) { break 1; }
$l2 = (($l2 + 4294967264) & 0xFFFFFFFF) & 4294967288;
$t48 = $l10; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = ($l2 < (unpack('V', $__astroCompiler_M, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l10 + 16; $t51 = $l2; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 2;
} while (false);
$t52 = C7214::f7214($l17, 8, 32);
$l2 = $t52;
$t53 = ($l2 === 0);
if ($t53) { break 5; }
} while (false);
$t54 = $l2 + 28; $t55 = $l11; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l2 + 24; $t57 = $l12; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 20; $t59 = $l16; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 16; $t61 = $l13; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 8; $t63 = $l18; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__stb($__astroCompiler_M, $t62, pack('e', $t63));
$t64 = $l2 + 4; $t65 = $l14; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2; $t67 = $l15; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$l10 = 2;
break 6;
} while (false);
$t68 = $l7 + 352; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l10 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l2 + 4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
C3016::f3016(($l8 + 112) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t69)[1]);
$t70 = C1157::f1157($l10, ($l8 + 112) & 0xFFFFFFFF);
$l2 = $t70;
$l10 = 5;
break 5;
} while (false);
$t71 = $l2 + 4; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l10 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l10 + 28; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = unpack('V', $__astroCompiler_M, $t72)[1];
if ($t73) { break 3; }
$t74 = $l7 + 352; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l2 = unpack('V', $__astroCompiler_M, $t74)[1];
C5931::f5931(($l8 + 64) & 0xFFFFFFFF, ($l10 + 8) & 0xFFFFFFFF);
$t75 = $l8 + 64; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l10 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = $l8 + 68; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
C1130::f1130(($l8 + 96) & 0xFFFFFFFF, $l2, $l10, ($l10 + (((unpack('V', $__astroCompiler_M, $t76)[1]) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t77 = $l8 + 124; $t78 = $l2; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l8 + 120; $t80 = 0; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l8 + 112; $t82 = 4; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = C2778::f2778($l2, 0, 0, ($l8 + 96) & 0xFFFFFFFF, ($l8 + 112) & 0xFFFFFFFF);
$l2 = $t83;
$l10 = 6;
break 4;
} while (false);
C11769::f11769(1096568, 191, 1096664);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1540::f1540(($l8 + 96) & 0xFFFFFFFF, $l2);
$t84 = $l8 + 100; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = $l8 + 104; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
C1315::f1315(($l8 + 112) & 0xFFFFFFFF, $l7, unpack('V', $__astroCompiler_M, $t84)[1], unpack('V', $__astroCompiler_M, $t85)[1]);
C20::f20(($l8 + 96) & 0xFFFFFFFF);
$t86 = $l7 + 352; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
C1316::f1316(($l7 + 104) & 0xFFFFFFFF, ($l8 + 112) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t86)[1]);
C1077::f1077(($l8 + 48) & 0xFFFFFFFF, ($l8 + 112) & 0xFFFFFFFF, $l7);
$t87 = $l8 + 52; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l10 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = C2358::f2358($l2);
$t89 = $l7 + 352; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
C2616::f2616(($l8 + 40) & 0xFFFFFFFF, $t88, unpack('V', $__astroCompiler_M, $t89)[1]);
$t90 = $l7 + 352; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = $l8 + 40; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$t92 = $l8 + 44; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
C1394::f1394(($l8 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t90)[1], 0, 0, 0, $l10, ord($__astroCompiler_M[$t91]), unpack('V', $__astroCompiler_M, $t92)[1]);
$t93 = $l8 + 36; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = $l2 + 4; $t95 = unpack('V', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l2; $t97 = 12; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255);
C1075::f1075(($l8 + 24) & 0xFFFFFFFF, ($l8 + 112) & 0xFFFFFFFF, $l7);
$t98 = $l8 + 28; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l2 = unpack('V', $__astroCompiler_M, $t98)[1];
$l10 = 7;
} while (false);
$t99 = $l7 + 352; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l11 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = $l8 + 140; $t101 = $l4; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l8 + 136; $t103 = $l3; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
$t104 = $l8 + 132; $t105 = $l2; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l8 + 128; $t107 = $l10; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255);
$t108 = $l8 + 124; $t109 = $l9; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l8 + 120; $t111 = $l1; if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255);
$t112 = $l8 + 116; $t113 = $l6; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l8 + 112; $t115 = $l5; if ($t114 < 0 || $t114 + 1 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255);
C1144::f1144(($l8 + 96) & 0xFFFFFFFF, $l11, ($l8 + 112) & 0xFFFFFFFF);
C1414::f1414(($l8 + 16) & 0xFFFFFFFF, 24, 0, 0, ($l8 + 96) & 0xFFFFFFFF, $l7);
$t116 = $l7 + 352; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$t117 = $l8 + 20; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
C1395::f1395(($l8 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t116)[1], 0, 0, 15, unpack('V', $__astroCompiler_M, $t117)[1]);
$t118 = $l8 + 12; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
C2642::f2642($l0, 6, unpack('V', $__astroCompiler_M, $t118)[1]);
} while (false);
$__astroCompiler_G0 = ($l8 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
