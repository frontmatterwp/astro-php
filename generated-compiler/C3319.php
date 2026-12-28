<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3319 {
public static function f3319($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l1 + 98; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 36; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 84; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 1);
if ($t4) { break 1; }
$l5 = ($l0 + 36) & 0xFFFFFFFF;
do {
$t5 = $l4 + 85; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) === 0);
if ($t6) { break 1; }
$t7 = $l4 + 80; $t8 = 1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
C2849::f2849($l0, $l1, $l2);
do {
$t9 = $l0 + 36; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l6 + 44; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 0);
if ($t11) { break 1; }
$l4 = ($l6 + 44) & 0xFFFFFFFF;
do {
$t12 = $l1 + 32; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) === 0);
if ($t13) { break 1; }
$l7 = ($l1 + 24) & 0xFFFFFFFF;
do {
$t14 = $l6 + 81; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ord($__astroCompiler_M[$t14]);
if ($t15) { break 1; }
$t16 = $l2 + 352; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C1316::f1316(($l2 + 104) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t16)[1]);
} while (false);
C3422::f3422(($l3 + 48) & 0xFFFFFFFF, $l7);
C1075::f1075(($l3 + 40) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, $l2);
$t17 = $l3 + 44; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = C2657::f2657($l4, 7, unpack('V', $__astroCompiler_M, $t17)[1], $l2);
$l4 = $t18;
$t19 = $l2 + 352; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C1395::f1395(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t19)[1], 0, 0, 12, $l4);
$t20 = $l3 + 36; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C3129::f3129(($l0 + 24) & 0xFFFFFFFF, 0, 6, unpack('V', $__astroCompiler_M, $t20)[1], 1098848);
break 2;
} while (false);
$t21 = $l6 + 56; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = C2562::f2562(($l2 + 224) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t21)[1]);
$t23 = $t22; $t24 = 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l6 + 56; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l7 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l1 + 24; $t27 = 0; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$l8 = ($l1 + 32) & 0xFFFFFFFF;
$t28 = $l4; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l8; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l4 + 8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l8 + 8; $t33 = unpack('V', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 48; $t35 = $l7; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 44; $t37 = 4294967295; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
do {
do {
$t38 = $l2 + 340; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l4; if ($t39 < 0 || $t39 + 2 > $__astroCompiler_N) __oob($t39);
$l7 = (ord($__astroCompiler_M[$t39]) | (ord($__astroCompiler_M[$t39 + 1]) << 8));
$t40 = ($l7 + 4294967134) & 0xFFFFFFFF;
if ($t40 === 0) { break 1; } elseif ($t40 === 1) { break 2; } elseif ($t40 === 2) { break 2; } elseif ($t40 === 3) { break 2; } elseif ($t40 === 4) { break 1; } else { break 2; }
} while (false);
$t41 = $l4 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l3 + 52; $t43 = unpack('V', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l3 + 48; $t45 = $l7; if ($t44 < 0 || $t44 + 2 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255);
$t46 = C2853::f2853(($l3 + 48) & 0xFFFFFFFF);
$l1 = $t46;
} while (false);
do {
$t47 = $l0 + 8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = ((unpack('V', $__astroCompiler_M, $t47)[1]) === 0);
if ($t48) { break 1; }
C1310::f1310(($l3 + 48) & 0xFFFFFFFF, $l0);
$t49 = $l2 + 352; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l3 + 68; $t51 = unpack('V', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
C1334::f1334(($l2 + 128) & 0xFFFFFFFF, $l1, ($l3 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t52 = $l6; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = ((unpack('V', $__astroCompiler_M, $t52)[1]) === 4294967295);
if ($t53) { break 1; }
do {
$t54 = $l0 + 69; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$t55 = ord($__astroCompiler_M[$t54]);
if ($t55) { break 1; }
$l9 = ($l6 + 28) & 0xFFFFFFFF;
$l7 = 0;
$t56 = $l3 + 180; $t57 = 0; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l3 + 172; $t59 = 0; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l3 + 164; $t61 = 17179869184; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l6 + 4; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l4 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l6 + 8; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l6 = ($l4 + (__mul32((unpack('V', $__astroCompiler_M, $t63)[1]), 52))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t64 = ($l4 === $l6);
if ($t64) { break 1; }
do {
$t65 = (($l4 + 49) & 0xFFFFFFFF); if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$t66 = ord($__astroCompiler_M[$t65]);
if ($t66) { break 1; }
$t67 = (($l4 + 48) & 0xFFFFFFFF); if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$l8 = (int)(((ord($__astroCompiler_M[$t67])) !== 255));
$t68 = $l8 & $l7;
if ($t68) { break 1; }
$t69 = (($l4 + 50) & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$t70 = ((ord($__astroCompiler_M[$t69])) !== 1);
if ($t70) { break 3; }
} while (false);
$l4 = ($l4 + 52) & 0xFFFFFFFF;
continue 3;
} while (false);
do {
$t71 = $l3 + 172; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = ((unpack('V', $__astroCompiler_M, $t71)[1]) === 0);
if ($t72) { break 1; }
$t73 = $l3 + 172; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = $l3 + 56; $t75 = unpack('V', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l3 + 164; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l3 + 48; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
C1331::f1331(($l2 + 128) & 0xFFFFFFFF, $l1, ($l3 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
C899::f899(($l3 + 164) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
$t79 = $l8;
if ($t79) { break 1; }
$t80 = C3179::f3179(($l3 + 180) & 0xFFFFFFFF, $l2);
C2658::f2658(($l3 + 24) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 22, $t80, $l2);
$t81 = $l3 + 28; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l8 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l3 + 24; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$l10 = ord($__astroCompiler_M[$t82]);
break 2;
} while (false);
$t83 = C2820::f2820($l9);
$t84 = C3180::f3180($l2);
C2658::f2658(($l3 + 16) & 0xFFFFFFFF, $t83, 22, $t84, $l2);
$l7 = 1;
$t85 = $l3 + 20; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l8 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l3 + 16; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$l10 = ord($__astroCompiler_M[$t86]);
} while (false);
$l4 = ($l4 + 52) & 0xFFFFFFFF;
C2642::f2642(($l3 + 164) & 0xFFFFFFFF, $l10, $l8);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t87 = $l6 + 4; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l4 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l6 + 8; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
C3191::f3191(($l3 + 140) & 0xFFFFFFFF, $l4, ($l4 + (__mul32((unpack('V', $__astroCompiler_M, $t88)[1]), 52))) & 0xFFFFFFFF);
do {
$t89 = $l3 + 148; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l6 = unpack('V', $__astroCompiler_M, $t89)[1];
$t90 = ($l6 === 0);
if ($t90) { break 1; }
C56::f56(($l3 + 8) & 0xFFFFFFFF, $l6, 4, 8);
$t91 = $l3 + 160; $t92 = 0; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l3 + 8; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l3 + 152; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l3 + 140; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l7 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l3 + 144; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l4 = unpack('V', $__astroCompiler_M, $t97)[1];
$l6 = __mul32($l6, 28);
$t98 = $l3 + 176; $t99 = ($l4 + $l6) & 0xFFFFFFFF; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 172; $t101 = $l7; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l3 + 168; $t103 = $l4; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 164; $t105 = $l4; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t106 = ($l6 === 0);
if ($t106) { break 2; }
$l7 = ($l4 + 28) & 0xFFFFFFFF;
$t107 = $l3 + 168; $t108 = $l7; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l4; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l8 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = ($l8 === 0);
if ($t110) { break 2; }
$t111 = $l4 + 4; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l3 + 184; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l3 + 180; $t115 = $l8; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l4 + 20; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
$t117 = $l3 + 56; $t118 = unpack('P', $__astroCompiler_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
__st64($__astroCompiler_M, $t117, $t118);
$t119 = $l4 + 12; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
$t120 = $l3 + 48; $t121 = unpack('P', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
$t122 = C2851::f2851(($l3 + 180) & 0xFFFFFFFF, $l2);
C2658::f2658($l3, ($l3 + 48) & 0xFFFFFFFF, 15, $t122, $l2);
$t123 = $l3; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$t124 = $l3 + 4; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
C2642::f2642(($l3 + 152) & 0xFFFFFFFF, ord($__astroCompiler_M[$t123]), unpack('V', $__astroCompiler_M, $t124)[1]);
$l6 = ($l6 + 4294967268) & 0xFFFFFFFF;
$l4 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3052::f3052(($l3 + 164) & 0xFFFFFFFF);
$t125 = $l3 + 160; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$t126 = $l3 + 56; $t127 = unpack('V', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l3 + 152; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l3 + 48; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
C1331::f1331(($l2 + 128) & 0xFFFFFFFF, $l1, ($l3 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
C54::f54(($l3 + 140) & 0xFFFFFFFF);
} while (false);
$t131 = $l0 + 32; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$t132 = ((unpack('V', $__astroCompiler_M, $t131)[1]) === 0);
if ($t132) { break 1; }
C1310::f1310(($l3 + 48) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
C1325::f1325(($l2 + 128) & 0xFFFFFFFF, $l1, ($l3 + 48) & 0xFFFFFFFF);
} while (false);
C2854::f2854(($l3 + 48) & 0xFFFFFFFF, $l5);
do {
$t133 = $l3 + 48; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = ((unpack('V', $__astroCompiler_M, $t133)[1]) === 4294967295);
if ($t134) { break 1; }
$t135 = $l0 + 64; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$t136 = $l3 + 56; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$t137 = $l0 + 64; $t138 = ((unpack('V', $__astroCompiler_M, $t135)[1]) - (unpack('V', $__astroCompiler_M, $t136)[1])) & 0xFFFFFFFF; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
} while (false);
C1532::f1532(($l3 + 48) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
