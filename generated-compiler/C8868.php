<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8868 {
public static function f8868($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 224) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 44);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t2 = ($l5 === $l1);
if ($t2) { break 1; }
$l7 = ($l6 + $l1) & 0xFFFFFFFF;
$t3 = $l7; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ((__s32($l8) > __s32(5))) ? (($l8 + 4294967290) & 0xFFFFFFFF) : 5;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 7; } elseif ($t4 === 2) { break 8; } elseif ($t4 === 3) { break 3; } elseif ($t4 === 4) { break 10; } elseif ($t4 === 5) { break 11; } elseif ($t4 === 6) { break 12; } elseif ($t4 === 7) { break 13; } elseif ($t4 === 8) { break 14; } elseif ($t4 === 9) { break 15; } elseif ($t4 === 10) { break 16; } elseif ($t4 === 11) { break 17; } elseif ($t4 === 12) { break 18; } else { break 2; }
} while (false);
$t5 = $l0; $t6 = 4294967294; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 24;
} while (false);
$t7 = (($l7 + 4) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('V', $__astroCompiler_M, $t7)[1];
$l8 = (($l8 > 1)) ? (($l8 + 4294967294) & 0xFFFFFFFF) : 9;
$t8 = ($l8 + 4294967289) & 0xFFFFFFFF;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 4; } else { break 2; }
} while (false);
$l8 = ($l7 + 4) & 0xFFFFFFFF;
$t9 = ($l3 === 0);
if ($t9) { break 19; }
$t10 = $l2 + 184; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) !== 4294967295);
if ($t11) { break 6; }
break 19;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t12 = $l8;
if ($t12 === 0) { break 2; } elseif ($t12 === 1) { break 3; } elseif ($t12 === 2) { break 4; } elseif ($t12 === 3) { break 5; } elseif ($t12 === 4) { break 6; } elseif ($t12 === 5) { break 7; } elseif ($t12 === 6) { break 8; } elseif ($t12 === 7) { break 1; } elseif ($t12 === 8) { break 9; } elseif ($t12 === 9) { break 1; } elseif ($t12 === 10) { break 29; } elseif ($t12 === 11) { break 30; } elseif ($t12 === 12) { break 10; } elseif ($t12 === 13) { break 11; } elseif ($t12 === 14) { break 12; } elseif ($t12 === 15) { break 13; } elseif ($t12 === 16) { break 14; } elseif ($t12 === 17) { break 15; } elseif ($t12 === 18) { break 16; } elseif ($t12 === 19) { break 17; } elseif ($t12 === 20) { break 18; } elseif ($t12 === 21) { break 19; } elseif ($t12 === 22) { break 20; } elseif ($t12 === 23) { break 21; } elseif ($t12 === 24) { break 22; } elseif ($t12 === 25) { break 23; } elseif ($t12 === 26) { break 24; } elseif ($t12 === 27) { break 25; } elseif ($t12 === 28) { break 26; } elseif ($t12 === 29) { break 27; } elseif ($t12 === 30) { break 28; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C244::f244(($l4 + 8) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t13 = $l4 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l4 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C9004::f9004($l4, unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1]);
$t15 = $l4 + 192; $t16 = 2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l4 + 196; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t20;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t21 = ($l7 === 0);
if ($t21) { break 47; }
break 44;
} while (false);
C244::f244(($l4 + 24) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t22 = $l4 + 24; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l4 + 28; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C9004::f9004(($l4 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1]);
$t24 = $l4 + 192; $t25 = 3; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 16; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l4 + 196; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t29;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t30 = $l7;
if ($t30) { break 43; }
break 46;
} while (false);
C244::f244(($l4 + 40) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t31 = $l4 + 40; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l4 + 44; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C9004::f9004(($l4 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1]);
$t33 = $l4 + 192; $t34 = 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l4 + 32; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l4 + 196; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t38;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t39 = $l7;
if ($t39) { break 42; }
break 45;
} while (false);
C244::f244(($l4 + 56) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t40 = $l4 + 56; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l4 + 60; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C9004::f9004(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t40)[1], unpack('V', $__astroCompiler_M, $t41)[1]);
$t42 = $l4 + 192; $t43 = 5; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4 + 48; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l4 + 196; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t47;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t48 = $l7;
if ($t48) { break 41; }
break 44;
} while (false);
C244::f244(($l4 + 72) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t49 = $l4 + 72; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l4 + 76; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
C9004::f9004(($l4 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t49)[1], unpack('V', $__astroCompiler_M, $t50)[1]);
$t51 = $l4 + 192; $t52 = 6; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l4 + 64; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l4 + 196; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t56;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t57 = $l7;
if ($t57) { break 40; }
break 43;
} while (false);
C244::f244(($l4 + 88) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t58 = $l4 + 88; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l4 + 92; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
C9004::f9004(($l4 + 80) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t58)[1], unpack('V', $__astroCompiler_M, $t59)[1]);
$t60 = $l4 + 192; $t61 = 7; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l4 + 80; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l4 + 196; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t65;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t66 = $l7;
if ($t66) { break 39; }
break 42;
} while (false);
$t67 = $l4 + 192; $t68 = 8; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = (($l7 + 8) & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l4 + 196; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t72;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t73 = $l7;
if ($t73) { break 38; }
break 41;
} while (false);
$t74 = $l4 + 192; $t75 = 10; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = (($l7 + 20) & 0xFFFFFFFF); if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$t77 = $l4 + 208; $t78 = ord($__astroCompiler_M[$t76]); if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255);
$t79 = (($l7 + 16) & 0xFFFFFFFF); if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = $l4 + 204; $t81 = unpack('g', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
__stb($__astroCompiler_M, $t80, pack('g', $t81));
$t82 = (($l7 + 8) & 0xFFFFFFFF); if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l4 + 196; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t85;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t86 = $l7;
if ($t86) { break 37; }
break 40;
} while (false);
$t87 = C9005::f9005(1209344, $l2);
$t88 = $t87;
if ($t88) { break 36; }
break 39;
} while (false);
$t89 = C9005::f9005(1209368, $l2);
$t90 = $t89;
if ($t90) { break 35; }
break 38;
} while (false);
$t91 = C9005::f9005(1209392, $l2);
$t92 = $t91;
if ($t92) { break 34; }
break 37;
} while (false);
$t93 = C9005::f9005(1209416, $l2);
$t94 = $t93;
if ($t94) { break 33; }
break 36;
} while (false);
$t95 = C9005::f9005(1209440, $l2);
$t96 = $t95;
if ($t96) { break 32; }
break 35;
} while (false);
$t97 = C9005::f9005(1209464, $l2);
$t98 = $t97;
if ($t98) { break 31; }
break 34;
} while (false);
$t99 = C9005::f9005(1209488, $l2);
$t100 = $t99;
if ($t100) { break 30; }
break 33;
} while (false);
$t101 = C9005::f9005(1209512, $l2);
$t102 = $t101;
if ($t102) { break 29; }
break 32;
} while (false);
$t103 = C9005::f9005(1209536, $l2);
$t104 = $t103;
if ($t104) { break 28; }
break 31;
} while (false);
$t105 = C9005::f9005(1209560, $l2);
$t106 = $t105;
if ($t106) { break 27; }
break 30;
} while (false);
C244::f244(($l4 + 120) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t107 = $l4 + 120; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = $l4 + 124; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
C9004::f9004(($l4 + 112) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t107)[1], unpack('V', $__astroCompiler_M, $t108)[1]);
$t109 = $l4 + 192; $t110 = 24; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l4 + 112; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l4 + 196; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t114;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t115 = $l7;
if ($t115) { break 26; }
break 29;
} while (false);
$t116 = C9005::f9005(1209584, $l2);
$t117 = $t116;
if ($t117) { break 25; }
break 28;
} while (false);
$t118 = C9005::f9005(1209608, $l2);
$t119 = $t118;
if ($t119) { break 24; }
break 27;
} while (false);
$t120 = C9005::f9005(1209632, $l2);
$t121 = $t120;
if ($t121) { break 23; }
break 26;
} while (false);
C244::f244(($l4 + 136) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t122 = $l4 + 136; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$t123 = $l4 + 140; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
C9004::f9004(($l4 + 128) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t122)[1], unpack('V', $__astroCompiler_M, $t123)[1]);
$t124 = $l4 + 192; $t125 = 28; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l4 + 128; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$t127 = $l4 + 196; $t128 = unpack('P', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$t129 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t129;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t130 = $l7;
if ($t130) { break 22; }
break 25;
} while (false);
C244::f244(($l4 + 152) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t131 = $l4 + 152; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$t132 = $l4 + 156; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
C9004::f9004(($l4 + 144) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t131)[1], unpack('V', $__astroCompiler_M, $t132)[1]);
$t133 = $l4 + 192; $t134 = 29; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l4 + 144; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
$t136 = $l4 + 196; $t137 = unpack('P', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
$t138 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t138;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t139 = $l7;
if ($t139) { break 21; }
break 24;
} while (false);
$t140 = C9005::f9005(1209656, $l2);
$t141 = $t140;
if ($t141) { break 20; }
break 23;
} while (false);
$t142 = C9005::f9005(1209680, $l2);
$t143 = $t142;
if ($t143) { break 19; }
break 22;
} while (false);
$t144 = C9005::f9005(1209704, $l2);
$t145 = $t144;
if ($t145) { break 18; }
break 21;
} while (false);
do {
$t146 = $l2 + 228; if ($t146 < 0 || $t146 + 1 > $__astroCompiler_N) __oob($t146);
$t147 = ord($__astroCompiler_M[$t146]);
if ($t147) { break 1; }
C244::f244(($l4 + 96) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t148 = $l4 + 96; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$t149 = $l4 + 100; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
C8874::f8874(($l4 + 192) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t148)[1], unpack('V', $__astroCompiler_M, $t149)[1]);
$t150 = $l4 + 192; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l7 = unpack('V', $__astroCompiler_M, $t150)[1];
$t151 = ($l7 === 4294967294);
if ($t151) { break 21; }
$t152 = $l4 + 204; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$t153 = $l4 + 184; $t154 = unpack('P', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
$t155 = $l4 + 196; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$t156 = $l4 + 176; $t157 = unpack('P', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
break 17;
} while (false);
C7486::f7486(($l4 + 192) & 0xFFFFFFFF, $l2, 32);
$t158 = $l4 + 192; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$l7 = unpack('V', $__astroCompiler_M, $t158)[1];
$t159 = ($l7 === 4294967294);
if ($t159) { break 20; }
$t160 = $l4 + 204; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
$t161 = $l4 + 184; $t162 = unpack('P', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
__st64($__astroCompiler_M, $t161, $t162);
$t163 = $l4 + 196; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
$t164 = $l4 + 176; $t165 = unpack('P', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
break 16;
} while (false);
$t166 = $l2 + 228; if ($t166 < 0 || $t166 + 1 > $__astroCompiler_N) __oob($t166);
$t167 = ord($__astroCompiler_M[$t166]);
if ($t167) { break 19; }
C244::f244(($l4 + 104) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t168 = $l4 + 192; $t169 = 13; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$__astroCompiler_M[$t168] = chr($t169 & 255); $__astroCompiler_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroCompiler_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroCompiler_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l4 + 104; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
$t171 = $l4 + 196; $t172 = unpack('P', $__astroCompiler_M, $t170)[1]; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
__st64($__astroCompiler_M, $t171, $t172);
$t173 = C9005::f9005(($l4 + 192) & 0xFFFFFFFF, $l2);
$l7 = $t173;
C9006::f9006(($l4 + 192) & 0xFFFFFFFF);
$t174 = $l7;
if ($t174) { break 16; }
break 19;
} while (false);
C7489::f7489(($l4 + 192) & 0xFFFFFFFF, ($l7 + 16) & 0xFFFFFFFF, $l2);
$t175 = $l4 + 192; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$l7 = unpack('V', $__astroCompiler_M, $t175)[1];
$t176 = ($l7 === 4294967294);
if ($t176) { break 18; }
$t177 = $l4 + 220; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$t178 = $l0 + 28; $t179 = unpack('V', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l4 + 212; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 20; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
$t183 = $l4 + 204; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
$t184 = $l0 + 12; $t185 = unpack('P', $__astroCompiler_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
__st64($__astroCompiler_M, $t184, $t185);
$t186 = $l4 + 196; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
$t187 = $l0 + 4; $t188 = unpack('P', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
__st64($__astroCompiler_M, $t187, $t188);
$t189 = $l0; $t190 = $l7; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255); $__astroCompiler_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroCompiler_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroCompiler_M[$t189 + 3] = chr(($t190 >> 24) & 255);
break 20;
} while (false);
C244::f244(($l4 + 160) & 0xFFFFFFFF, ($l7 + 12) & 0xFFFFFFFF);
$t191 = (($l7 + 20) & 0xFFFFFFFF); if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$t192 = $l4 + 160; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = $l4 + 164; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
C9007::f9007(($l4 + 192) & 0xFFFFFFFF, unpack('g', $__astroCompiler_M, $t191)[1], unpack('V', $__astroCompiler_M, $t192)[1], unpack('V', $__astroCompiler_M, $t193)[1], $l2);
$t194 = $l4 + 192; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$l7 = unpack('V', $__astroCompiler_M, $t194)[1];
$t195 = ($l7 === 4294967294);
if ($t195) { break 17; }
$t196 = $l4 + 220; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$t197 = $l0 + 28; $t198 = unpack('V', $__astroCompiler_M, $t196)[1]; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255); $__astroCompiler_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroCompiler_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroCompiler_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = $l4 + 212; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
$t200 = $l0 + 20; $t201 = unpack('P', $__astroCompiler_M, $t199)[1]; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
__st64($__astroCompiler_M, $t200, $t201);
$t202 = $l4 + 204; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
$t203 = $l0 + 12; $t204 = unpack('P', $__astroCompiler_M, $t202)[1]; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
__st64($__astroCompiler_M, $t203, $t204);
$t205 = $l4 + 196; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
$t206 = $l0 + 4; $t207 = unpack('P', $__astroCompiler_M, $t205)[1]; if ($t206 < 0 || $t206 + 8 > $__astroCompiler_N) __oob($t206);
__st64($__astroCompiler_M, $t206, $t207);
$t208 = $l0; $t209 = $l7; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
break 19;
} while (false);
C8686::f8686(($l4 + 192) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, $l2);
$t210 = $l4 + 192; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$l7 = unpack('V', $__astroCompiler_M, $t210)[1];
$t211 = ($l7 === 4294967294);
if ($t211) { break 16; }
$t212 = $l4 + 220; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$t213 = $l0 + 28; $t214 = unpack('V', $__astroCompiler_M, $t212)[1]; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroCompiler_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroCompiler_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l4 + 212; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
$t216 = $l0 + 20; $t217 = unpack('P', $__astroCompiler_M, $t215)[1]; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
__st64($__astroCompiler_M, $t216, $t217);
$t218 = $l4 + 204; if ($t218 < 0 || $t218 + 8 > $__astroCompiler_N) __oob($t218);
$t219 = $l0 + 12; $t220 = unpack('P', $__astroCompiler_M, $t218)[1]; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
__st64($__astroCompiler_M, $t219, $t220);
$t221 = $l4 + 196; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
$t222 = $l0 + 4; $t223 = unpack('P', $__astroCompiler_M, $t221)[1]; if ($t222 < 0 || $t222 + 8 > $__astroCompiler_N) __oob($t222);
__st64($__astroCompiler_M, $t222, $t223);
$t224 = $l0; $t225 = $l7; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255); $__astroCompiler_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroCompiler_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroCompiler_M[$t224 + 3] = chr(($t225 >> 24) & 255);
break 18;
} while (false);
C9008::f9008(($l4 + 192) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, $l2, $l3);
$t226 = $l4 + 192; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$l7 = unpack('V', $__astroCompiler_M, $t226)[1];
$t227 = ($l7 === 4294967294);
if ($t227) { break 15; }
$t228 = $l4 + 220; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$t229 = $l0 + 28; $t230 = unpack('V', $__astroCompiler_M, $t228)[1]; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$__astroCompiler_M[$t229] = chr($t230 & 255); $__astroCompiler_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroCompiler_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroCompiler_M[$t229 + 3] = chr(($t230 >> 24) & 255);
$t231 = $l4 + 212; if ($t231 < 0 || $t231 + 8 > $__astroCompiler_N) __oob($t231);
$t232 = $l0 + 20; $t233 = unpack('P', $__astroCompiler_M, $t231)[1]; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
__st64($__astroCompiler_M, $t232, $t233);
$t234 = $l4 + 204; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
$t235 = $l0 + 12; $t236 = unpack('P', $__astroCompiler_M, $t234)[1]; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
__st64($__astroCompiler_M, $t235, $t236);
$t237 = $l4 + 196; if ($t237 < 0 || $t237 + 8 > $__astroCompiler_N) __oob($t237);
$t238 = $l0 + 4; $t239 = unpack('P', $__astroCompiler_M, $t237)[1]; if ($t238 < 0 || $t238 + 8 > $__astroCompiler_N) __oob($t238);
__st64($__astroCompiler_M, $t238, $t239);
$t240 = $l0; $t241 = $l7; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$__astroCompiler_M[$t240] = chr($t241 & 255); $__astroCompiler_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroCompiler_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroCompiler_M[$t240 + 3] = chr(($t241 >> 24) & 255);
break 17;
} while (false);
$t242 = C9009::f9009($l8);
$t243 = $t242;
if ($t243) { break 13; }
C244::f244(($l4 + 168) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF);
$t244 = $l4 + 168; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$t245 = $l4 + 172; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
C7346::f7346(($l4 + 192) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t244)[1], unpack('V', $__astroCompiler_M, $t245)[1]);
$t246 = (($l7 + 12) & 0xFFFFFFFF); if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$t247 = (($l7 + 16) & 0xFFFFFFFF); if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
C9010::f9010($l0, $l2, ($l4 + 192) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t246)[1], unpack('V', $__astroCompiler_M, $t247)[1]);
break 16;
} while (false);
C9011::f9011(($l4 + 192) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, $l2, $l3);
$t248 = $l4 + 192; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$l7 = unpack('V', $__astroCompiler_M, $t248)[1];
$t249 = ($l7 === 4294967294);
if ($t249) { break 13; }
$t250 = $l4 + 220; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$t251 = $l0 + 28; $t252 = unpack('V', $__astroCompiler_M, $t250)[1]; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$__astroCompiler_M[$t251] = chr($t252 & 255); $__astroCompiler_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroCompiler_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroCompiler_M[$t251 + 3] = chr(($t252 >> 24) & 255);
$t253 = $l4 + 212; if ($t253 < 0 || $t253 + 8 > $__astroCompiler_N) __oob($t253);
$t254 = $l0 + 20; $t255 = unpack('P', $__astroCompiler_M, $t253)[1]; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
__st64($__astroCompiler_M, $t254, $t255);
$t256 = $l4 + 204; if ($t256 < 0 || $t256 + 8 > $__astroCompiler_N) __oob($t256);
$t257 = $l0 + 12; $t258 = unpack('P', $__astroCompiler_M, $t256)[1]; if ($t257 < 0 || $t257 + 8 > $__astroCompiler_N) __oob($t257);
__st64($__astroCompiler_M, $t257, $t258);
$t259 = $l4 + 196; if ($t259 < 0 || $t259 + 8 > $__astroCompiler_N) __oob($t259);
$t260 = $l0 + 4; $t261 = unpack('P', $__astroCompiler_M, $t259)[1]; if ($t260 < 0 || $t260 + 8 > $__astroCompiler_N) __oob($t260);
__st64($__astroCompiler_M, $t260, $t261);
$t262 = $l0; $t263 = $l7; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$__astroCompiler_M[$t262] = chr($t263 & 255); $__astroCompiler_M[$t262 + 1] = chr(($t263 >> 8) & 255); $__astroCompiler_M[$t262 + 2] = chr(($t263 >> 16) & 255); $__astroCompiler_M[$t262 + 3] = chr(($t263 >> 24) & 255);
break 15;
} while (false);
C9012::f9012(($l4 + 192) & 0xFFFFFFFF, $l7, $l2, $l3);
$t264 = $l4 + 192; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
$l7 = unpack('V', $__astroCompiler_M, $t264)[1];
$t265 = ($l7 === 4294967294);
if ($t265) { break 12; }
$t266 = $l4 + 220; if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
$t267 = $l0 + 28; $t268 = unpack('V', $__astroCompiler_M, $t266)[1]; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$__astroCompiler_M[$t267] = chr($t268 & 255); $__astroCompiler_M[$t267 + 1] = chr(($t268 >> 8) & 255); $__astroCompiler_M[$t267 + 2] = chr(($t268 >> 16) & 255); $__astroCompiler_M[$t267 + 3] = chr(($t268 >> 24) & 255);
$t269 = $l4 + 212; if ($t269 < 0 || $t269 + 8 > $__astroCompiler_N) __oob($t269);
$t270 = $l0 + 20; $t271 = unpack('P', $__astroCompiler_M, $t269)[1]; if ($t270 < 0 || $t270 + 8 > $__astroCompiler_N) __oob($t270);
__st64($__astroCompiler_M, $t270, $t271);
$t272 = $l4 + 204; if ($t272 < 0 || $t272 + 8 > $__astroCompiler_N) __oob($t272);
$t273 = $l0 + 12; $t274 = unpack('P', $__astroCompiler_M, $t272)[1]; if ($t273 < 0 || $t273 + 8 > $__astroCompiler_N) __oob($t273);
__st64($__astroCompiler_M, $t273, $t274);
$t275 = $l4 + 196; if ($t275 < 0 || $t275 + 8 > $__astroCompiler_N) __oob($t275);
$t276 = $l0 + 4; $t277 = unpack('P', $__astroCompiler_M, $t275)[1]; if ($t276 < 0 || $t276 + 8 > $__astroCompiler_N) __oob($t276);
__st64($__astroCompiler_M, $t276, $t277);
$t278 = $l0; $t279 = $l7; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$__astroCompiler_M[$t278] = chr($t279 & 255); $__astroCompiler_M[$t278 + 1] = chr(($t279 >> 8) & 255); $__astroCompiler_M[$t278 + 2] = chr(($t279 >> 16) & 255); $__astroCompiler_M[$t278 + 3] = chr(($t279 >> 24) & 255);
break 14;
} while (false);
C9013::f9013(($l4 + 192) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, $l2, $l3);
$t280 = $l4 + 192; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$l7 = unpack('V', $__astroCompiler_M, $t280)[1];
$t281 = ($l7 === 4294967294);
if ($t281) { break 11; }
$t282 = $l4 + 220; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$t283 = $l0 + 28; $t284 = unpack('V', $__astroCompiler_M, $t282)[1]; if ($t283 < 0 || $t283 + 4 > $__astroCompiler_N) __oob($t283);
$__astroCompiler_M[$t283] = chr($t284 & 255); $__astroCompiler_M[$t283 + 1] = chr(($t284 >> 8) & 255); $__astroCompiler_M[$t283 + 2] = chr(($t284 >> 16) & 255); $__astroCompiler_M[$t283 + 3] = chr(($t284 >> 24) & 255);
$t285 = $l4 + 212; if ($t285 < 0 || $t285 + 8 > $__astroCompiler_N) __oob($t285);
$t286 = $l0 + 20; $t287 = unpack('P', $__astroCompiler_M, $t285)[1]; if ($t286 < 0 || $t286 + 8 > $__astroCompiler_N) __oob($t286);
__st64($__astroCompiler_M, $t286, $t287);
$t288 = $l4 + 204; if ($t288 < 0 || $t288 + 8 > $__astroCompiler_N) __oob($t288);
$t289 = $l0 + 12; $t290 = unpack('P', $__astroCompiler_M, $t288)[1]; if ($t289 < 0 || $t289 + 8 > $__astroCompiler_N) __oob($t289);
__st64($__astroCompiler_M, $t289, $t290);
$t291 = $l4 + 196; if ($t291 < 0 || $t291 + 8 > $__astroCompiler_N) __oob($t291);
$t292 = $l0 + 4; $t293 = unpack('P', $__astroCompiler_M, $t291)[1]; if ($t292 < 0 || $t292 + 8 > $__astroCompiler_N) __oob($t292);
__st64($__astroCompiler_M, $t292, $t293);
$t294 = $l0; $t295 = $l7; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$__astroCompiler_M[$t294] = chr($t295 & 255); $__astroCompiler_M[$t294 + 1] = chr(($t295 >> 8) & 255); $__astroCompiler_M[$t294 + 2] = chr(($t295 >> 16) & 255); $__astroCompiler_M[$t294 + 3] = chr(($t295 >> 24) & 255);
break 13;
} while (false);
C9014::f9014(($l4 + 192) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF);
$t296 = $l4 + 192; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$t297 = $l4 + 196; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
$t298 = $l4 + 200; if ($t298 < 0 || $t298 + 4 > $__astroCompiler_N) __oob($t298);
C9007::f9007(($l4 + 192) & 0xFFFFFFFF, unpack('g', $__astroCompiler_M, $t296)[1], unpack('V', $__astroCompiler_M, $t297)[1], unpack('V', $__astroCompiler_M, $t298)[1], $l2);
$t299 = $l4 + 192; if ($t299 < 0 || $t299 + 4 > $__astroCompiler_N) __oob($t299);
$l7 = unpack('V', $__astroCompiler_M, $t299)[1];
$t300 = ($l7 === 4294967294);
if ($t300) { break 10; }
$t301 = $l4 + 220; if ($t301 < 0 || $t301 + 4 > $__astroCompiler_N) __oob($t301);
$t302 = $l0 + 28; $t303 = unpack('V', $__astroCompiler_M, $t301)[1]; if ($t302 < 0 || $t302 + 4 > $__astroCompiler_N) __oob($t302);
$__astroCompiler_M[$t302] = chr($t303 & 255); $__astroCompiler_M[$t302 + 1] = chr(($t303 >> 8) & 255); $__astroCompiler_M[$t302 + 2] = chr(($t303 >> 16) & 255); $__astroCompiler_M[$t302 + 3] = chr(($t303 >> 24) & 255);
$t304 = $l4 + 212; if ($t304 < 0 || $t304 + 8 > $__astroCompiler_N) __oob($t304);
$t305 = $l0 + 20; $t306 = unpack('P', $__astroCompiler_M, $t304)[1]; if ($t305 < 0 || $t305 + 8 > $__astroCompiler_N) __oob($t305);
__st64($__astroCompiler_M, $t305, $t306);
$t307 = $l4 + 204; if ($t307 < 0 || $t307 + 8 > $__astroCompiler_N) __oob($t307);
$t308 = $l0 + 12; $t309 = unpack('P', $__astroCompiler_M, $t307)[1]; if ($t308 < 0 || $t308 + 8 > $__astroCompiler_N) __oob($t308);
__st64($__astroCompiler_M, $t308, $t309);
$t310 = $l4 + 196; if ($t310 < 0 || $t310 + 8 > $__astroCompiler_N) __oob($t310);
$t311 = $l0 + 4; $t312 = unpack('P', $__astroCompiler_M, $t310)[1]; if ($t311 < 0 || $t311 + 8 > $__astroCompiler_N) __oob($t311);
__st64($__astroCompiler_M, $t311, $t312);
$t313 = $l0; $t314 = $l7; if ($t313 < 0 || $t313 + 4 > $__astroCompiler_N) __oob($t313);
$__astroCompiler_M[$t313] = chr($t314 & 255); $__astroCompiler_M[$t313 + 1] = chr(($t314 >> 8) & 255); $__astroCompiler_M[$t313 + 2] = chr(($t314 >> 16) & 255); $__astroCompiler_M[$t313 + 3] = chr(($t314 >> 24) & 255);
break 12;
} while (false);
C7488::f7488(($l4 + 192) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, $l2);
$t315 = $l4 + 192; if ($t315 < 0 || $t315 + 4 > $__astroCompiler_N) __oob($t315);
$l7 = unpack('V', $__astroCompiler_M, $t315)[1];
$t316 = ($l7 === 4294967294);
if ($t316) { break 9; }
$t317 = $l4 + 220; if ($t317 < 0 || $t317 + 4 > $__astroCompiler_N) __oob($t317);
$t318 = $l0 + 28; $t319 = unpack('V', $__astroCompiler_M, $t317)[1]; if ($t318 < 0 || $t318 + 4 > $__astroCompiler_N) __oob($t318);
$__astroCompiler_M[$t318] = chr($t319 & 255); $__astroCompiler_M[$t318 + 1] = chr(($t319 >> 8) & 255); $__astroCompiler_M[$t318 + 2] = chr(($t319 >> 16) & 255); $__astroCompiler_M[$t318 + 3] = chr(($t319 >> 24) & 255);
$t320 = $l4 + 212; if ($t320 < 0 || $t320 + 8 > $__astroCompiler_N) __oob($t320);
$t321 = $l0 + 20; $t322 = unpack('P', $__astroCompiler_M, $t320)[1]; if ($t321 < 0 || $t321 + 8 > $__astroCompiler_N) __oob($t321);
__st64($__astroCompiler_M, $t321, $t322);
$t323 = $l4 + 204; if ($t323 < 0 || $t323 + 8 > $__astroCompiler_N) __oob($t323);
$t324 = $l0 + 12; $t325 = unpack('P', $__astroCompiler_M, $t323)[1]; if ($t324 < 0 || $t324 + 8 > $__astroCompiler_N) __oob($t324);
__st64($__astroCompiler_M, $t324, $t325);
$t326 = $l4 + 196; if ($t326 < 0 || $t326 + 8 > $__astroCompiler_N) __oob($t326);
$t327 = $l0 + 4; $t328 = unpack('P', $__astroCompiler_M, $t326)[1]; if ($t327 < 0 || $t327 + 8 > $__astroCompiler_N) __oob($t327);
__st64($__astroCompiler_M, $t327, $t328);
$t329 = $l0; $t330 = $l7; if ($t329 < 0 || $t329 + 4 > $__astroCompiler_N) __oob($t329);
$__astroCompiler_M[$t329] = chr($t330 & 255); $__astroCompiler_M[$t329 + 1] = chr(($t330 >> 8) & 255); $__astroCompiler_M[$t329 + 2] = chr(($t330 >> 16) & 255); $__astroCompiler_M[$t329 + 3] = chr(($t330 >> 24) & 255);
break 11;
} while (false);
C9015::f9015(($l4 + 192) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, $l2);
$t331 = $l4 + 192; if ($t331 < 0 || $t331 + 4 > $__astroCompiler_N) __oob($t331);
$l7 = unpack('V', $__astroCompiler_M, $t331)[1];
$t332 = ($l7 === 4294967294);
if ($t332) { break 8; }
$t333 = $l4 + 220; if ($t333 < 0 || $t333 + 4 > $__astroCompiler_N) __oob($t333);
$t334 = $l0 + 28; $t335 = unpack('V', $__astroCompiler_M, $t333)[1]; if ($t334 < 0 || $t334 + 4 > $__astroCompiler_N) __oob($t334);
$__astroCompiler_M[$t334] = chr($t335 & 255); $__astroCompiler_M[$t334 + 1] = chr(($t335 >> 8) & 255); $__astroCompiler_M[$t334 + 2] = chr(($t335 >> 16) & 255); $__astroCompiler_M[$t334 + 3] = chr(($t335 >> 24) & 255);
$t336 = $l4 + 212; if ($t336 < 0 || $t336 + 8 > $__astroCompiler_N) __oob($t336);
$t337 = $l0 + 20; $t338 = unpack('P', $__astroCompiler_M, $t336)[1]; if ($t337 < 0 || $t337 + 8 > $__astroCompiler_N) __oob($t337);
__st64($__astroCompiler_M, $t337, $t338);
$t339 = $l4 + 204; if ($t339 < 0 || $t339 + 8 > $__astroCompiler_N) __oob($t339);
$t340 = $l0 + 12; $t341 = unpack('P', $__astroCompiler_M, $t339)[1]; if ($t340 < 0 || $t340 + 8 > $__astroCompiler_N) __oob($t340);
__st64($__astroCompiler_M, $t340, $t341);
$t342 = $l4 + 196; if ($t342 < 0 || $t342 + 8 > $__astroCompiler_N) __oob($t342);
$t343 = $l0 + 4; $t344 = unpack('P', $__astroCompiler_M, $t342)[1]; if ($t343 < 0 || $t343 + 8 > $__astroCompiler_N) __oob($t343);
__st64($__astroCompiler_M, $t343, $t344);
$t345 = $l0; $t346 = $l7; if ($t345 < 0 || $t345 + 4 > $__astroCompiler_N) __oob($t345);
$__astroCompiler_M[$t345] = chr($t346 & 255); $__astroCompiler_M[$t345 + 1] = chr(($t346 >> 8) & 255); $__astroCompiler_M[$t345 + 2] = chr(($t346 >> 16) & 255); $__astroCompiler_M[$t345 + 3] = chr(($t346 >> 24) & 255);
break 10;
} while (false);
C8920::f8920(($l4 + 192) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, $l2);
$t347 = $l4 + 192; if ($t347 < 0 || $t347 + 4 > $__astroCompiler_N) __oob($t347);
$l7 = unpack('V', $__astroCompiler_M, $t347)[1];
$t348 = ($l7 === 4294967294);
if ($t348) { break 7; }
$t349 = $l4 + 220; if ($t349 < 0 || $t349 + 4 > $__astroCompiler_N) __oob($t349);
$t350 = $l0 + 28; $t351 = unpack('V', $__astroCompiler_M, $t349)[1]; if ($t350 < 0 || $t350 + 4 > $__astroCompiler_N) __oob($t350);
$__astroCompiler_M[$t350] = chr($t351 & 255); $__astroCompiler_M[$t350 + 1] = chr(($t351 >> 8) & 255); $__astroCompiler_M[$t350 + 2] = chr(($t351 >> 16) & 255); $__astroCompiler_M[$t350 + 3] = chr(($t351 >> 24) & 255);
$t352 = $l4 + 212; if ($t352 < 0 || $t352 + 8 > $__astroCompiler_N) __oob($t352);
$t353 = $l0 + 20; $t354 = unpack('P', $__astroCompiler_M, $t352)[1]; if ($t353 < 0 || $t353 + 8 > $__astroCompiler_N) __oob($t353);
__st64($__astroCompiler_M, $t353, $t354);
$t355 = $l4 + 204; if ($t355 < 0 || $t355 + 8 > $__astroCompiler_N) __oob($t355);
$t356 = $l0 + 12; $t357 = unpack('P', $__astroCompiler_M, $t355)[1]; if ($t356 < 0 || $t356 + 8 > $__astroCompiler_N) __oob($t356);
__st64($__astroCompiler_M, $t356, $t357);
$t358 = $l4 + 196; if ($t358 < 0 || $t358 + 8 > $__astroCompiler_N) __oob($t358);
$t359 = $l0 + 4; $t360 = unpack('P', $__astroCompiler_M, $t358)[1]; if ($t359 < 0 || $t359 + 8 > $__astroCompiler_N) __oob($t359);
__st64($__astroCompiler_M, $t359, $t360);
$t361 = $l0; $t362 = $l7; if ($t361 < 0 || $t361 + 4 > $__astroCompiler_N) __oob($t361);
$__astroCompiler_M[$t361] = chr($t362 & 255); $__astroCompiler_M[$t361 + 1] = chr(($t362 >> 8) & 255); $__astroCompiler_M[$t361 + 2] = chr(($t362 >> 16) & 255); $__astroCompiler_M[$t361 + 3] = chr(($t362 >> 24) & 255);
break 9;
} while (false);
C9016::f9016(($l4 + 192) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, $l2);
$t363 = $l4 + 192; if ($t363 < 0 || $t363 + 4 > $__astroCompiler_N) __oob($t363);
$l7 = unpack('V', $__astroCompiler_M, $t363)[1];
$t364 = ($l7 === 4294967294);
if ($t364) { break 6; }
$t365 = $l4 + 220; if ($t365 < 0 || $t365 + 4 > $__astroCompiler_N) __oob($t365);
$t366 = $l0 + 28; $t367 = unpack('V', $__astroCompiler_M, $t365)[1]; if ($t366 < 0 || $t366 + 4 > $__astroCompiler_N) __oob($t366);
$__astroCompiler_M[$t366] = chr($t367 & 255); $__astroCompiler_M[$t366 + 1] = chr(($t367 >> 8) & 255); $__astroCompiler_M[$t366 + 2] = chr(($t367 >> 16) & 255); $__astroCompiler_M[$t366 + 3] = chr(($t367 >> 24) & 255);
$t368 = $l4 + 212; if ($t368 < 0 || $t368 + 8 > $__astroCompiler_N) __oob($t368);
$t369 = $l0 + 20; $t370 = unpack('P', $__astroCompiler_M, $t368)[1]; if ($t369 < 0 || $t369 + 8 > $__astroCompiler_N) __oob($t369);
__st64($__astroCompiler_M, $t369, $t370);
$t371 = $l4 + 204; if ($t371 < 0 || $t371 + 8 > $__astroCompiler_N) __oob($t371);
$t372 = $l0 + 12; $t373 = unpack('P', $__astroCompiler_M, $t371)[1]; if ($t372 < 0 || $t372 + 8 > $__astroCompiler_N) __oob($t372);
__st64($__astroCompiler_M, $t372, $t373);
$t374 = $l4 + 196; if ($t374 < 0 || $t374 + 8 > $__astroCompiler_N) __oob($t374);
$t375 = $l0 + 4; $t376 = unpack('P', $__astroCompiler_M, $t374)[1]; if ($t375 < 0 || $t375 + 8 > $__astroCompiler_N) __oob($t375);
__st64($__astroCompiler_M, $t375, $t376);
$t377 = $l0; $t378 = $l7; if ($t377 < 0 || $t377 + 4 > $__astroCompiler_N) __oob($t377);
$__astroCompiler_M[$t377] = chr($t378 & 255); $__astroCompiler_M[$t377 + 1] = chr(($t378 >> 8) & 255); $__astroCompiler_M[$t377 + 2] = chr(($t378 >> 16) & 255); $__astroCompiler_M[$t377 + 3] = chr(($t378 >> 24) & 255);
break 8;
} while (false);
C9017::f9017(($l4 + 192) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, $l2);
$t379 = $l4 + 192; if ($t379 < 0 || $t379 + 4 > $__astroCompiler_N) __oob($t379);
$l7 = unpack('V', $__astroCompiler_M, $t379)[1];
$t380 = ($l7 === 4294967294);
if ($t380) { break 5; }
$t381 = $l4 + 220; if ($t381 < 0 || $t381 + 4 > $__astroCompiler_N) __oob($t381);
$t382 = $l0 + 28; $t383 = unpack('V', $__astroCompiler_M, $t381)[1]; if ($t382 < 0 || $t382 + 4 > $__astroCompiler_N) __oob($t382);
$__astroCompiler_M[$t382] = chr($t383 & 255); $__astroCompiler_M[$t382 + 1] = chr(($t383 >> 8) & 255); $__astroCompiler_M[$t382 + 2] = chr(($t383 >> 16) & 255); $__astroCompiler_M[$t382 + 3] = chr(($t383 >> 24) & 255);
$t384 = $l4 + 212; if ($t384 < 0 || $t384 + 8 > $__astroCompiler_N) __oob($t384);
$t385 = $l0 + 20; $t386 = unpack('P', $__astroCompiler_M, $t384)[1]; if ($t385 < 0 || $t385 + 8 > $__astroCompiler_N) __oob($t385);
__st64($__astroCompiler_M, $t385, $t386);
$t387 = $l4 + 204; if ($t387 < 0 || $t387 + 8 > $__astroCompiler_N) __oob($t387);
$t388 = $l0 + 12; $t389 = unpack('P', $__astroCompiler_M, $t387)[1]; if ($t388 < 0 || $t388 + 8 > $__astroCompiler_N) __oob($t388);
__st64($__astroCompiler_M, $t388, $t389);
$t390 = $l4 + 196; if ($t390 < 0 || $t390 + 8 > $__astroCompiler_N) __oob($t390);
$t391 = $l0 + 4; $t392 = unpack('P', $__astroCompiler_M, $t390)[1]; if ($t391 < 0 || $t391 + 8 > $__astroCompiler_N) __oob($t391);
__st64($__astroCompiler_M, $t391, $t392);
$t393 = $l0; $t394 = $l7; if ($t393 < 0 || $t393 + 4 > $__astroCompiler_N) __oob($t393);
$__astroCompiler_M[$t393] = chr($t394 & 255); $__astroCompiler_M[$t393 + 1] = chr(($t394 >> 8) & 255); $__astroCompiler_M[$t393 + 2] = chr(($t394 >> 16) & 255); $__astroCompiler_M[$t393 + 3] = chr(($t394 >> 24) & 255);
break 7;
} while (false);
$t395 = $l4 + 212; if ($t395 < 0 || $t395 + 4 > $__astroCompiler_N) __oob($t395);
$l1 = unpack('V', $__astroCompiler_M, $t395)[1];
$t396 = $l4 + 216; if ($t396 < 0 || $t396 + 8 > $__astroCompiler_N) __oob($t396);
$l9 = unpack('P', $__astroCompiler_M, $t396)[1];
break 2;
} while (false);
$l1 = 2147483648;
$l7 = 4294967295;
} while (false);
$t397 = $l0; $t398 = $l7; if ($t397 < 0 || $t397 + 4 > $__astroCompiler_N) __oob($t397);
$__astroCompiler_M[$t397] = chr($t398 & 255); $__astroCompiler_M[$t397 + 1] = chr(($t398 >> 8) & 255); $__astroCompiler_M[$t397 + 2] = chr(($t398 >> 16) & 255); $__astroCompiler_M[$t397 + 3] = chr(($t398 >> 24) & 255);
$t399 = $l4 + 176; if ($t399 < 0 || $t399 + 8 > $__astroCompiler_N) __oob($t399);
$t400 = $l0 + 4; $t401 = unpack('P', $__astroCompiler_M, $t399)[1]; if ($t400 < 0 || $t400 + 8 > $__astroCompiler_N) __oob($t400);
__st64($__astroCompiler_M, $t400, $t401);
$t402 = $l4 + 184; if ($t402 < 0 || $t402 + 8 > $__astroCompiler_N) __oob($t402);
$t403 = $l0 + 12; $t404 = unpack('P', $__astroCompiler_M, $t402)[1]; if ($t403 < 0 || $t403 + 8 > $__astroCompiler_N) __oob($t403);
__st64($__astroCompiler_M, $t403, $t404);
$t405 = $l0 + 24; $t406 = $l9; if ($t405 < 0 || $t405 + 8 > $__astroCompiler_N) __oob($t405);
__st64($__astroCompiler_M, $t405, $t406);
$t407 = $l0 + 20; $t408 = $l1; if ($t407 < 0 || $t407 + 4 > $__astroCompiler_N) __oob($t407);
$__astroCompiler_M[$t407] = chr($t408 & 255); $__astroCompiler_M[$t407 + 1] = chr(($t408 >> 8) & 255); $__astroCompiler_M[$t407 + 2] = chr(($t408 >> 16) & 255); $__astroCompiler_M[$t407 + 3] = chr(($t408 >> 24) & 255);
break 4;
} while (false);
C9018::f9018(($l4 + 192) & 0xFFFFFFFF, $l8, $l2);
$t409 = $l4 + 192; if ($t409 < 0 || $t409 + 4 > $__astroCompiler_N) __oob($t409);
$l7 = unpack('V', $__astroCompiler_M, $t409)[1];
$t410 = ($l7 === 4294967294);
if ($t410) { break 1; }
$t411 = $l4 + 220; if ($t411 < 0 || $t411 + 4 > $__astroCompiler_N) __oob($t411);
$t412 = $l0 + 28; $t413 = unpack('V', $__astroCompiler_M, $t411)[1]; if ($t412 < 0 || $t412 + 4 > $__astroCompiler_N) __oob($t412);
$__astroCompiler_M[$t412] = chr($t413 & 255); $__astroCompiler_M[$t412 + 1] = chr(($t413 >> 8) & 255); $__astroCompiler_M[$t412 + 2] = chr(($t413 >> 16) & 255); $__astroCompiler_M[$t412 + 3] = chr(($t413 >> 24) & 255);
$t414 = $l4 + 212; if ($t414 < 0 || $t414 + 8 > $__astroCompiler_N) __oob($t414);
$t415 = $l0 + 20; $t416 = unpack('P', $__astroCompiler_M, $t414)[1]; if ($t415 < 0 || $t415 + 8 > $__astroCompiler_N) __oob($t415);
__st64($__astroCompiler_M, $t415, $t416);
$t417 = $l4 + 204; if ($t417 < 0 || $t417 + 8 > $__astroCompiler_N) __oob($t417);
$t418 = $l0 + 12; $t419 = unpack('P', $__astroCompiler_M, $t417)[1]; if ($t418 < 0 || $t418 + 8 > $__astroCompiler_N) __oob($t418);
__st64($__astroCompiler_M, $t418, $t419);
$t420 = $l4 + 196; if ($t420 < 0 || $t420 + 8 > $__astroCompiler_N) __oob($t420);
$t421 = $l0 + 4; $t422 = unpack('P', $__astroCompiler_M, $t420)[1]; if ($t421 < 0 || $t421 + 8 > $__astroCompiler_N) __oob($t421);
__st64($__astroCompiler_M, $t421, $t422);
$t423 = $l0; $t424 = $l7; if ($t423 < 0 || $t423 + 4 > $__astroCompiler_N) __oob($t423);
$__astroCompiler_M[$t423] = chr($t424 & 255); $__astroCompiler_M[$t423 + 1] = chr(($t424 >> 8) & 255); $__astroCompiler_M[$t423 + 2] = chr(($t424 >> 16) & 255); $__astroCompiler_M[$t423 + 3] = chr(($t424 >> 24) & 255);
break 3;
} while (false);
$l1 = ($l1 + 44) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l4 + 224) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
