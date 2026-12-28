<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9229 {
public static function f9229($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 240) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C9028::f9028($l2);
C9215::f9215(($l3 + 152) & 0xFFFFFFFF, $l3, $l2, 1);
$t0 = $l3 + 160; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l3 + 96; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l3 + 168; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l3 + 104; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l3 + 180; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 176; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 156; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
do {
do {
do {
$t9 = $l3 + 152; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l7 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l7 === 4294967294);
if ($t10) { break 1; }
$t11 = $l3 + 184; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 104; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 16; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l3 + 96; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l0 + 32; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0 + 28; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 24; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 4; $t25 = $l6; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l7; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 2;
} while (false);
do {
$t28 = ($l6 !== 4294967295);
if ($t28) { break 1; }
$t29 = $l3 + 104; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l3 + 164; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l3 + 96; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 156; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 176; $t36 = $l4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l3 + 172; $t38 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 152; $t40 = 0; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
C9024::f9024($l0, $l2, ($l3 + 152) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t41 = ($l5 === 0);
if ($t41) { break 1; }
$t42 = $l3 + 152; $t43 = $l6; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l3 + 96; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l3 + 156; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l3 + 104; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 164; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l3 + 92; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l3 + 88; $t53 = $l5; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$l7 = 0;
$t54 = $l6;
if ($t54 === 0) { break 5; } elseif ($t54 === 1) { break 2; } elseif ($t54 === 2) { break 2; } elseif ($t54 === 3) { break 5; } elseif ($t54 === 4) { break 3; } elseif ($t54 === 5) { break 4; } else { break 5; }
} while (false);
C11753::f11753(1204335, 40, 1204692);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1204335, 40, 1204708);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 1;
$l8 = 0;
break 2;
} while (false);
$l7 = 1;
$t55 = $l3 + 168; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l9 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 164; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l10 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l3 + 160; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l11 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l3 + 156; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l8 = unpack('V', $__astroCompiler_M, $t58)[1];
} while (false);
$t59 = $l3 + 232; $t60 = $l9; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 228; $t62 = $l10; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 224; $t64 = $l11; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l3 + 220; $t66 = $l8; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l3 + 216; $t68 = $l7; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
do {
$t69 = ($l6 === 5);
if ($t69) { break 1; }
C9219::f9219(($l3 + 152) & 0xFFFFFFFF);
} while (false);
$l6 = ($l3 + 220) & 0xFFFFFFFF;
C7511::f7511(($l3 + 80) & 0xFFFFFFFF, $l2);
$t70 = $l3 + 84; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l8 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l3 + 80; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l11 = unpack('V', $__astroCompiler_M, $t71)[1];
C11460::f11460(($l3 + 120) & 0xFFFFFFFF, $l2);
do {
do {
$t72 = $l3 + 120; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = ((unpack('V', $__astroCompiler_M, $t72)[1]) === 4294967295);
if ($t73) { break 1; }
C7514::f7514(($l3 + 72) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF);
$t74 = $l3 + 72; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l3 + 76; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
C11406::f11406(($l3 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t74)[1], unpack('V', $__astroCompiler_M, $t75)[1]);
$t76 = $l3 + 64; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l3 + 68; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
C9217::f9217(($l3 + 56) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t76)[1], unpack('V', $__astroCompiler_M, $t77)[1]);
$t78 = $l3 + 60; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l8 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l3 + 56; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l11 = unpack('V', $__astroCompiler_M, $t79)[1];
C9217::f9217(($l3 + 48) & 0xFFFFFFFF, $l5, $l4);
$t80 = $l3 + 52; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l5 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l3 + 48; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l4 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = ($l7 === 0);
if ($t82) { break 2; }
$t83 = C7522::f7522(52);
$l2 = $t83;
$t84 = $l2; $t85 = 1; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l2 + 48; $t87 = 0; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255);
$t88 = $l2 + 44; $t89 = $l8; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l2 + 40; $t91 = $l11; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l2 + 36; $t93 = $l5; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l2 + 32; $t95 = $l4; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l2 + 20; $t97 = 0; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255);
$t98 = $l0 + 8; $t99 = $l2; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l0 + 4; $t101 = 41; if ($t100 < 0 || $t100 + 1 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255);
$t102 = $l0; $t103 = 4294967294; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l6; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l2 + 4; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = $l6 + 8; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l2 + 12; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
C7422::f7422(($l3 + 120) & 0xFFFFFFFF);
break 3;
} while (false);
$l10 = 1;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t110 = $l3 + 124; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l12 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = $l12; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l9 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = (((($l9 > 1)) ? (($l9 + 4294967294) & 0xFFFFFFFF) : 9) + 4294967290) & 0xFFFFFFFF;
if ($t112 === 0) { break 1; } elseif ($t112 === 1) { break 2; } elseif ($t112 === 2) { break 2; } elseif ($t112 === 3) { break 2; } elseif ($t112 === 4) { break 2; } elseif ($t112 === 5) { break 2; } elseif ($t112 === 6) { break 2; } elseif ($t112 === 7) { break 2; } elseif ($t112 === 8) { break 2; } elseif ($t112 === 9) { break 7; } elseif ($t112 === 10) { break 3; } elseif ($t112 === 11) { break 4; } elseif ($t112 === 12) { break 5; } elseif ($t112 === 13) { break 6; } else { break 2; }
} while (false);
$l10 = 0;
$t113 = $l12 + 4; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$t114 = ((unpack('V', $__astroCompiler_M, $t113)[1]) === 61);
if ($t114) { break 6; }
} while (false);
C7582::f7582(($l3 + 192) & 0xFFFFFFFF, $l12);
$t115 = $l3 + 188; $t116 = 9; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
C9025::f9025(($l3 + 152) & 0xFFFFFFFF, ($l3 + 188) & 0xFFFFFFFF);
$t117 = $l3 + 184; $t118 = $l8; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l3 + 180; $t120 = $l11; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l3 + 152) & 0xFFFFFFFF, 36);
C7422::f7422(($l3 + 120) & 0xFFFFFFFF);
break 6;
} while (false);
$l10 = 2;
break 4;
} while (false);
$l10 = 3;
break 3;
} while (false);
$l10 = 5;
break 2;
} while (false);
$l10 = 4;
} while (false);
C7422::f7422(($l3 + 120) & 0xFFFFFFFF);
C9230::f9230(($l3 + 120) & 0xFFFFFFFF, $l2);
do {
do {
$t121 = $l3 + 120; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l8 = unpack('V', $__astroCompiler_M, $t121)[1];
$t122 = ($l8 === 4294967295);
if ($t122) { break 1; }
$t123 = ($l8 >= 33);
if ($t123) { break 2; }
$t124 = $l3 + 136; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$t125 = $l3 + 208; $t126 = unpack('P', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l3 + 128; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l3 + 200; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l3 + 120; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$t131 = $l3 + 192; $t132 = unpack('P', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l3 + 188; $t134 = 17; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l3 + 144; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
$l17 = unpack('P', $__astroCompiler_M, $t135)[1];
C9025::f9025(($l3 + 152) & 0xFFFFFFFF, ($l3 + 188) & 0xFFFFFFFF);
$t136 = $l3 + 180; $t137 = $l17; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
__copy($__astroCompiler_M, $l0, ($l3 + 152) & 0xFFFFFFFF, 36);
break 3;
} while (false);
$t138 = $l3 + 124; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
C7514::f7514(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t138)[1]);
$t139 = $l3 + 44; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l8 = unpack('V', $__astroCompiler_M, $t139)[1];
$t140 = $l3 + 116; $t141 = $l8; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l3 + 40; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l11 = unpack('V', $__astroCompiler_M, $t142)[1];
$t143 = $l3 + 112; $t144 = $l11; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$l9 = 0;
do {
do {
do {
do {
do {
$t145 = $l10;
if ($t145 === 0) { break 5; } elseif ($t145 === 1) { break 1; } elseif ($t145 === 2) { break 5; } elseif ($t145 === 3) { break 2; } elseif ($t145 === 4) { break 2; } elseif ($t145 === 5) { break 2; } else { break 5; }
} while (false);
$l9 = 1;
$l12 = $l11;
$l13 = $l8;
$t146 = ($l8 + 1) & 0xFFFFFFFF;
if ($t146 === 0) { break 2; } elseif ($t146 === 1) { break 4; } else { break 3; }
} while (false);
$l9 = $l8;
do {
$t147 = ($l8 !== 4294967295);
if ($t147) { break 1; }
$t148 = $l11 + 8; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l9 = unpack('V', $__astroCompiler_M, $t148)[1];
} while (false);
$l9 = (int)(($l9 === 0));
break 3;
} while (false);
$t149 = $l11 + 8; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$l13 = unpack('V', $__astroCompiler_M, $t149)[1];
$t150 = ($l13 === 0);
if ($t150) { break 2; }
$t151 = $l11 + 4; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l12 = unpack('V', $__astroCompiler_M, $t151)[1];
} while (false);
$t152 = 0 + 1221740; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$l17 = unpack('P', $__astroCompiler_M, $t152)[1];
$t153 = $l3 + 176; $t154 = 0; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l3 + 168; $t156 = $l12; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l3 + 160; $t158 = $l12; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l3 + 152; $t160 = $l17; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
$t161 = $l3 + 164; $t162 = $l13; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l3 + 172; $t164 = ($l12 + $l13) & 0xFFFFFFFF; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9231::f9231(($l3 + 120) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
$t165 = $l3 + 120; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$t166 = unpack('V', $__astroCompiler_M, $t165)[1];
if ($t166 === 0) { break 2; } elseif ($t166 === 1) { continue 1; } elseif ($t166 === 2) { break 3; } else { break 2; }
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 1;
break 2;
} while (false);
$l9 = 0;
} while (false);
C11407::f11407(($l3 + 152) & 0xFFFFFFFF, $l2);
$t167 = $l3 + 156; if ($t167 < 0 || $t167 + 1 > $__astroCompiler_N) __oob($t167);
$l12 = ord($__astroCompiler_M[$t167]);
do {
$t168 = $l3 + 152; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$l2 = unpack('V', $__astroCompiler_M, $t168)[1];
$t169 = ($l2 === 4294967295);
if ($t169) { break 1; }
$t170 = $l3 + 172; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$t171 = $l0 + 24; $t172 = unpack('V', $__astroCompiler_M, $t170)[1]; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l3 + 165; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
$t174 = $l0 + 17; $t175 = unpack('P', $__astroCompiler_M, $t173)[1]; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
__st64($__astroCompiler_M, $t174, $t175);
$t176 = $l3 + 157; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l0 + 9; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
$t179 = $l3 + 176; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$t180 = $l0 + 28; $t181 = unpack('P', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
__st64($__astroCompiler_M, $t180, $t181);
$t182 = $l0 + 8; $t183 = $l12; if ($t182 < 0 || $t182 + 1 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255);
$t184 = $l0 + 4; $t185 = $l2; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$__astroCompiler_M[$t184] = chr($t185 & 255); $__astroCompiler_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroCompiler_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroCompiler_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l0; $t187 = 4294967295; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
C305::f305(($l3 + 112) & 0xFFFFFFFF);
break 3;
} while (false);
C9217::f9217(($l3 + 32) & 0xFFFFFFFF, $l11, $l8);
$l2 = $l5;
$l6 = $l4;
do {
$t188 = ($l4 !== 4294967295);
if ($t188) { break 1; }
$t189 = $l5 + 8; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$l6 = unpack('V', $__astroCompiler_M, $t189)[1];
$t190 = $l5 + 4; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$l2 = unpack('V', $__astroCompiler_M, $t190)[1];
} while (false);
$t191 = $l3 + 36; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$l13 = unpack('V', $__astroCompiler_M, $t191)[1];
$t192 = $l3 + 32; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$l14 = unpack('V', $__astroCompiler_M, $t192)[1];
$t193 = $l3 + 188; $t194 = $l2; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255); $__astroCompiler_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroCompiler_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroCompiler_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$t195 = $l3 + 192; $t196 = ($l2 + $l6) & 0xFFFFFFFF; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l3 + 152; $t198 = 0; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255); $__astroCompiler_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroCompiler_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroCompiler_M[$t197 + 3] = chr(($t198 >> 24) & 255);
C9232::f9232(($l3 + 24) & 0xFFFFFFFF, ($l3 + 188) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
do {
do {
do {
$t199 = $l3 + 24; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$l15 = unpack('V', $__astroCompiler_M, $t199)[1];
$t200 = ($l15 !== 1);
if ($t200) { break 1; }
$t201 = $l3 + 28; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$l2 = unpack('V', $__astroCompiler_M, $t201)[1];
$t202 = $l3 + 128; $t203 = 0; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l3 + 120; $t205 = 4294967296; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
__st64($__astroCompiler_M, $t204, $t205);
$t206 = $l3 + 156; $t207 = 1217192; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l3 + 160; $t209 = 1610612768; if ($t208 < 0 || $t208 + 8 > $__astroCompiler_N) __oob($t208);
__st64($__astroCompiler_M, $t208, $t209);
$t210 = $l3 + 152; $t211 = ($l3 + 120) & 0xFFFFFFFF; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$l6 = $l5;
$l8 = $l4;
do {
$t212 = ($l4 !== 4294967295);
if ($t212) { break 1; }
$t213 = $l5 + 8; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$l8 = unpack('V', $__astroCompiler_M, $t213)[1];
$t214 = $l5 + 4; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$l6 = unpack('V', $__astroCompiler_M, $t214)[1];
} while (false);
$t215 = C11863::f11863($l6, $l8, ($l3 + 152) & 0xFFFFFFFF);
$t216 = $t215;
if ($t216) { break 6; }
$t217 = $l3 + 128; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$l8 = unpack('V', $__astroCompiler_M, $t217)[1];
$t218 = $l3 + 124; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$l11 = unpack('V', $__astroCompiler_M, $t218)[1];
$t219 = $l3 + 120; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$l16 = unpack('V', $__astroCompiler_M, $t219)[1];
do {
$t220 = ($l2 === 0);
if ($t220) { break 1; }
do {
$t221 = ($l2 < $l8);
if ($t221) { break 1; }
$t222 = ($l2 === $l8);
if ($t222) { break 2; }
break 11;
} while (false);
$t223 = (($l11 + $l2) & 0xFFFFFFFF); if ($t223 < 0 || $t223 + 1 > $__astroCompiler_N) __oob($t223);
$t224 = (__s32((__s8_32(ord($__astroCompiler_M[$t223])))) <= __s32(4294967231));
if ($t224) { break 10; }
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t225 = ($l8 === $l2);
if ($t225) { break 2; }
$l6 = ($l11 + $l2) & 0xFFFFFFFF;
$t226 = $l6; if ($t226 < 0 || $t226 + 1 > $__astroCompiler_N) __oob($t226);
$t227 = $l6;
$l6 = ord($__astroCompiler_M[$t226]);
$t228 = $t227; $t229 = (((((($l6 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l6; if ($t228 < 0 || $t228 + 1 > $__astroCompiler_N) __oob($t228);
$__astroCompiler_M[$t228] = chr($t229 & 255);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t230 = $l3 + 160; $t231 = $l8; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$__astroCompiler_M[$t230] = chr($t231 & 255); $__astroCompiler_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroCompiler_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroCompiler_M[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l3 + 156; $t233 = $l11; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
$__astroCompiler_M[$t232] = chr($t233 & 255); $__astroCompiler_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroCompiler_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroCompiler_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = $l3 + 152; $t235 = $l16; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$__astroCompiler_M[$t234] = chr($t235 & 255); $__astroCompiler_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroCompiler_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroCompiler_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = C9233::f9233(($l3 + 152) & 0xFFFFFFFF);
$l2 = $t236;
break 2;
} while (false);
C7514::f7514(($l3 + 16) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF);
$t237 = $l3 + 16; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$l2 = unpack('V', $__astroCompiler_M, $t237)[1];
$l8 = $l2;
$t238 = $l3 + 20; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$l6 = unpack('V', $__astroCompiler_M, $t238)[1];
$l11 = $l6;
$t239 = ($l6 !== 4294967295);
if ($t239) { break 2; }
} while (false);
$t240 = $l2 + 8; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$l11 = unpack('V', $__astroCompiler_M, $t240)[1];
$t241 = $l2 + 4; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$l8 = unpack('V', $__astroCompiler_M, $t241)[1];
$l6 = 4294967295;
} while (false);
$t242 = C11405::f11405($l12, $l8, $l11, $l7);
$l7 = $t242;
C9217::f9217(($l3 + 8) & 0xFFFFFFFF, $l2, $l6);
$t243 = $l3 + 12; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$l8 = unpack('V', $__astroCompiler_M, $t243)[1];
$t244 = $l3 + 156; $t245 = $l8; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$__astroCompiler_M[$t244] = chr($t245 & 255); $__astroCompiler_M[$t244 + 1] = chr(($t245 >> 8) & 255); $__astroCompiler_M[$t244 + 2] = chr(($t245 >> 16) & 255); $__astroCompiler_M[$t244 + 3] = chr(($t245 >> 24) & 255);
$t246 = $l3 + 8; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$l11 = unpack('V', $__astroCompiler_M, $t246)[1];
$t247 = $l3 + 152; $t248 = $l11; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$__astroCompiler_M[$t247] = chr($t248 & 255); $__astroCompiler_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroCompiler_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroCompiler_M[$t247 + 3] = chr(($t248 >> 24) & 255);
C9217::f9217($l3, $l5, $l4);
$l6 = $l7 & 255;
$t249 = $l3 + 4; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$l5 = unpack('V', $__astroCompiler_M, $t249)[1];
$t250 = $l3; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$l4 = unpack('V', $__astroCompiler_M, $t250)[1];
do {
do {
do {
$t251 = $l3 + 216; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$t252 = unpack('V', $__astroCompiler_M, $t251)[1];
if ($t252) { break 1; }
$t253 = (($l15 & 1) === 0);
if ($t253) { break 2; }
} while (false);
$t254 = C7522::f7522(52);
$l2 = $t254;
$t255 = $l2 + 48; $t256 = $l9; if ($t255 < 0 || $t255 + 1 > $__astroCompiler_N) __oob($t255);
$__astroCompiler_M[$t255] = chr($t256 & 255);
$t257 = $l2 + 44; $t258 = $l8; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$__astroCompiler_M[$t257] = chr($t258 & 255); $__astroCompiler_M[$t257 + 1] = chr(($t258 >> 8) & 255); $__astroCompiler_M[$t257 + 2] = chr(($t258 >> 16) & 255); $__astroCompiler_M[$t257 + 3] = chr(($t258 >> 24) & 255);
$t259 = $l2 + 40; $t260 = $l11; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255); $__astroCompiler_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroCompiler_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroCompiler_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l2 + 36; $t262 = $l5; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$__astroCompiler_M[$t261] = chr($t262 & 255); $__astroCompiler_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroCompiler_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroCompiler_M[$t261 + 3] = chr(($t262 >> 24) & 255);
$t263 = $l2 + 32; $t264 = $l4; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l2 + 28; $t266 = $l13; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255); $__astroCompiler_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroCompiler_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroCompiler_M[$t265 + 3] = chr(($t266 >> 24) & 255);
$t267 = $l2 + 24; $t268 = $l14; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$__astroCompiler_M[$t267] = chr($t268 & 255); $__astroCompiler_M[$t267 + 1] = chr(($t268 >> 8) & 255); $__astroCompiler_M[$t267 + 2] = chr(($t268 >> 16) & 255); $__astroCompiler_M[$t267 + 3] = chr(($t268 >> 24) & 255);
$t269 = $l2 + 22; $t270 = $l6; if ($t269 < 0 || $t269 + 1 > $__astroCompiler_N) __oob($t269);
$__astroCompiler_M[$t269] = chr($t270 & 255);
$t271 = $l2 + 21; $t272 = $l10; if ($t271 < 0 || $t271 + 1 > $__astroCompiler_N) __oob($t271);
$__astroCompiler_M[$t271] = chr($t272 & 255);
$t273 = $l2 + 20; $t274 = 1; if ($t273 < 0 || $t273 + 1 > $__astroCompiler_N) __oob($t273);
$__astroCompiler_M[$t273] = chr($t274 & 255);
$t275 = $l3 + 232; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$t276 = $l2 + 16; $t277 = unpack('V', $__astroCompiler_M, $t275)[1]; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$__astroCompiler_M[$t276] = chr($t277 & 255); $__astroCompiler_M[$t276 + 1] = chr(($t277 >> 8) & 255); $__astroCompiler_M[$t276 + 2] = chr(($t277 >> 16) & 255); $__astroCompiler_M[$t276 + 3] = chr(($t277 >> 24) & 255);
$t278 = $l3 + 224; if ($t278 < 0 || $t278 + 8 > $__astroCompiler_N) __oob($t278);
$t279 = $l2 + 8; $t280 = unpack('P', $__astroCompiler_M, $t278)[1]; if ($t279 < 0 || $t279 + 8 > $__astroCompiler_N) __oob($t279);
__st64($__astroCompiler_M, $t279, $t280);
$t281 = $l3 + 216; if ($t281 < 0 || $t281 + 8 > $__astroCompiler_N) __oob($t281);
$t282 = $l2; $t283 = unpack('P', $__astroCompiler_M, $t281)[1]; if ($t282 < 0 || $t282 + 8 > $__astroCompiler_N) __oob($t282);
__st64($__astroCompiler_M, $t282, $t283);
$l6 = 41;
break 2;
} while (false);
$t284 = $l0 + 26; $t285 = $l9; if ($t284 < 0 || $t284 + 1 > $__astroCompiler_N) __oob($t284);
$__astroCompiler_M[$t284] = chr($t285 & 255);
$t286 = $l0 + 25; $t287 = $l6; if ($t286 < 0 || $t286 + 1 > $__astroCompiler_N) __oob($t286);
$__astroCompiler_M[$t286] = chr($t287 & 255);
$t288 = $l0 + 24; $t289 = $l10; if ($t288 < 0 || $t288 + 1 > $__astroCompiler_N) __oob($t288);
$__astroCompiler_M[$t288] = chr($t289 & 255);
$t290 = $l0 + 20; $t291 = $l13; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$__astroCompiler_M[$t290] = chr($t291 & 255); $__astroCompiler_M[$t290 + 1] = chr(($t291 >> 8) & 255); $__astroCompiler_M[$t290 + 2] = chr(($t291 >> 16) & 255); $__astroCompiler_M[$t290 + 3] = chr(($t291 >> 24) & 255);
$t292 = $l0 + 16; $t293 = $l14; if ($t292 < 0 || $t292 + 4 > $__astroCompiler_N) __oob($t292);
$__astroCompiler_M[$t292] = chr($t293 & 255); $__astroCompiler_M[$t292 + 1] = chr(($t293 >> 8) & 255); $__astroCompiler_M[$t292 + 2] = chr(($t293 >> 16) & 255); $__astroCompiler_M[$t292 + 3] = chr(($t293 >> 24) & 255);
$t294 = $l0 + 12; $t295 = $l5; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$__astroCompiler_M[$t294] = chr($t295 & 255); $__astroCompiler_M[$t294 + 1] = chr(($t295 >> 8) & 255); $__astroCompiler_M[$t294 + 2] = chr(($t295 >> 16) & 255); $__astroCompiler_M[$t294 + 3] = chr(($t295 >> 24) & 255);
C7468::f7468(($l3 + 152) & 0xFFFFFFFF);
$l6 = 40;
$l2 = $l4;
} while (false);
$t296 = $l0 + 8; $t297 = $l2; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$__astroCompiler_M[$t296] = chr($t297 & 255); $__astroCompiler_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroCompiler_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroCompiler_M[$t296 + 3] = chr(($t297 >> 24) & 255);
$t298 = $l0 + 4; $t299 = $l6; if ($t298 < 0 || $t298 + 1 > $__astroCompiler_N) __oob($t298);
$__astroCompiler_M[$t298] = chr($t299 & 255);
$t300 = $l0; $t301 = 4294967294; if ($t300 < 0 || $t300 + 4 > $__astroCompiler_N) __oob($t300);
$__astroCompiler_M[$t300] = chr($t301 & 255); $__astroCompiler_M[$t300 + 1] = chr(($t301 >> 8) & 255); $__astroCompiler_M[$t300 + 2] = chr(($t301 >> 16) & 255); $__astroCompiler_M[$t300 + 3] = chr(($t301 >> 24) & 255);
break 5;
} while (false);
$t302 = $l3 + 136; if ($t302 < 0 || $t302 + 8 > $__astroCompiler_N) __oob($t302);
$t303 = $l0 + 20; $t304 = unpack('P', $__astroCompiler_M, $t302)[1]; if ($t303 < 0 || $t303 + 8 > $__astroCompiler_N) __oob($t303);
__st64($__astroCompiler_M, $t303, $t304);
$t305 = $l3 + 128; if ($t305 < 0 || $t305 + 8 > $__astroCompiler_N) __oob($t305);
$t306 = $l0 + 12; $t307 = unpack('P', $__astroCompiler_M, $t305)[1]; if ($t306 < 0 || $t306 + 8 > $__astroCompiler_N) __oob($t306);
__st64($__astroCompiler_M, $t306, $t307);
$t308 = $l3 + 120; if ($t308 < 0 || $t308 + 8 > $__astroCompiler_N) __oob($t308);
$t309 = $l0 + 4; $t310 = unpack('P', $__astroCompiler_M, $t308)[1]; if ($t309 < 0 || $t309 + 8 > $__astroCompiler_N) __oob($t309);
__st64($__astroCompiler_M, $t309, $t310);
$t311 = $l3 + 144; if ($t311 < 0 || $t311 + 8 > $__astroCompiler_N) __oob($t311);
$t312 = $l0 + 28; $t313 = unpack('P', $__astroCompiler_M, $t311)[1]; if ($t312 < 0 || $t312 + 8 > $__astroCompiler_N) __oob($t312);
__st64($__astroCompiler_M, $t312, $t313);
$t314 = $l0; $t315 = 4294967295; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$__astroCompiler_M[$t314] = chr($t315 & 255); $__astroCompiler_M[$t314 + 1] = chr(($t315 >> 8) & 255); $__astroCompiler_M[$t314 + 2] = chr(($t315 >> 16) & 255); $__astroCompiler_M[$t314 + 3] = chr(($t315 >> 24) & 255);
} while (false);
C305::f305(($l3 + 88) & 0xFFFFFFFF);
$t316 = ($l7 === 0);
if ($t316) { break 3; }
C9234::f9234($l6);
break 3;
} while (false);
C11813::f11813(1217216, 55, ($l3 + 239) & 0xFFFFFFFF, 1212512, 1217272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t317 = $l0 + 20; $t318 = $l8; if ($t317 < 0 || $t317 + 4 > $__astroCompiler_N) __oob($t317);
$__astroCompiler_M[$t317] = chr($t318 & 255); $__astroCompiler_M[$t317 + 1] = chr(($t318 >> 8) & 255); $__astroCompiler_M[$t317 + 2] = chr(($t318 >> 16) & 255); $__astroCompiler_M[$t317 + 3] = chr(($t318 >> 24) & 255);
$t319 = $l0 + 16; $t320 = $l11; if ($t319 < 0 || $t319 + 4 > $__astroCompiler_N) __oob($t319);
$__astroCompiler_M[$t319] = chr($t320 & 255); $__astroCompiler_M[$t319 + 1] = chr(($t320 >> 8) & 255); $__astroCompiler_M[$t319 + 2] = chr(($t320 >> 16) & 255); $__astroCompiler_M[$t319 + 3] = chr(($t320 >> 24) & 255);
$t321 = $l0 + 12; $t322 = $l5; if ($t321 < 0 || $t321 + 4 > $__astroCompiler_N) __oob($t321);
$__astroCompiler_M[$t321] = chr($t322 & 255); $__astroCompiler_M[$t321 + 1] = chr(($t322 >> 8) & 255); $__astroCompiler_M[$t321 + 2] = chr(($t322 >> 16) & 255); $__astroCompiler_M[$t321 + 3] = chr(($t322 >> 24) & 255);
$t323 = $l0 + 8; $t324 = $l4; if ($t323 < 0 || $t323 + 4 > $__astroCompiler_N) __oob($t323);
$__astroCompiler_M[$t323] = chr($t324 & 255); $__astroCompiler_M[$t323 + 1] = chr(($t324 >> 8) & 255); $__astroCompiler_M[$t323 + 2] = chr(($t324 >> 16) & 255); $__astroCompiler_M[$t323 + 3] = chr(($t324 >> 24) & 255);
$t325 = $l0 + 4; $t326 = 39; if ($t325 < 0 || $t325 + 1 > $__astroCompiler_N) __oob($t325);
$__astroCompiler_M[$t325] = chr($t326 & 255);
$t327 = $l0; $t328 = 4294967294; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$__astroCompiler_M[$t327] = chr($t328 & 255); $__astroCompiler_M[$t327 + 1] = chr(($t328 >> 8) & 255); $__astroCompiler_M[$t327 + 2] = chr(($t328 >> 16) & 255); $__astroCompiler_M[$t327 + 3] = chr(($t328 >> 24) & 255);
C7422::f7422(($l3 + 120) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 240) & 0xFFFFFFFF;
return;
} while (false);
C11805::f11805($l11, $l8, $l2, $l8, 1204724);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
