<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3151 {
public static function f3151($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 272) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 26);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C5931::f5931(($l3 + 96) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t2)[1]) + 28) & 0xFFFFFFFF);
$t3 = $l3 + 96; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 100; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = ($l4 + (((unpack('V', $__astroCompiler_M, $t4)[1]) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l4 === $l5);
if ($t5) { break 2; }
$t6 = $l4 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$l8 = ($l4 + 32) & 0xFFFFFFFF;
$l4 = $l8;
$t8 = ($l6 < 8);
if ($t8) { continue 1; }
$t9 = $l3 + 116; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 108; $t12 = $l7; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 112; $t14 = ((($l7 + $l6) & 0xFFFFFFFF) + 4294967289) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5932::f5932(($l3 + 88) & 0xFFFFFFFF, ($l3 + 108) & 0xFFFFFFFF);
$t15 = $l3 + 88; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) === 0);
if ($t16) { break 2; }
$t17 = $l3 + 89; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l9 = ord($__astroCompiler_M[$t17]);
$t18 = $l3 + 116; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l3 + 116; $t20 = ($l4 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = (($l9 & 255) !== 60);
if ($t21) { continue 1; }
$l9 = ($l4 + 8) & 0xFFFFFFFF;
do {
do {
$t22 = ($l4 > 4294967287);
if ($t22) { break 1; }
$t23 = ($l9 > $l6);
if ($t23) { break 1; }
$t24 = (($l7 + $l4) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l3 + 184; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$l10 = 2;
$l9 = 0;
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t27 = (($l9 & 1) === 0);
if ($t27) { break 1; }
$t28 = ($l4 !== 8);
if ($t28) { break 2; }
break 5;
} while (false);
$t29 = ($l10 >= ((8 - $l4) & 0xFFFFFFFF));
if ($t29) { break 4; }
$l4 = ($l10 + $l4) & 0xFFFFFFFF;
} while (false);
$l9 = ((($l3 + 184) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$t30 = $l9; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = $l9; $t32 = (ord($__astroCompiler_M[$t30])) | 32; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$l9 = 1;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l10 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770($l4, $l9, $l6, 1096760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l3 + 184; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = ((unpack('P', $__astroCompiler_M, $t33)[1]) !== 8390322045806915388);
if ($t34) { continue 1; }
break;
}
$t35 = $l2 + 352; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C2616::f2616(($l3 + 80) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t35)[1]);
do {
$t36 = $l3 + 80; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = ((ord($__astroCompiler_M[$t36])) !== 26);
if ($t37) { break 1; }
$t38 = $l3 + 84; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l4 + 16; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l10 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l4 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l6 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l4 + 8; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$l7 = ord($__astroCompiler_M[$t41]);
$t42 = $l4 + 4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l8 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l5 = unpack('V', $__astroCompiler_M, $t43)[1];
__copy($__astroCompiler_M, ($l3 + 108) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF, 44);
C1018::f1018(($l3 + 152) & 0xFFFFFFFF, $l2, 1107480, 14, 4294967295, 1);
C1074::f1074(($l3 + 72) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, $l2);
$t44 = $l3 + 184; $t45 = 0; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l3 + 192; $t47 = 0; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$t48 = $l3 + 216; $t49 = 0; if ($t48 < 0 || $t48 + 2 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255);
$t50 = $l3 + 208; $t51 = -4294967296; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l3 + 204; $t53 = 255; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l3 + 200; $t55 = 0; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l3 + 76; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l3 + 196; $t58 = unpack('V', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l2 + 352; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l4 = unpack('V', $__astroCompiler_M, $t59)[1];
C1153::f1153(($l3 + 256) & 0xFFFFFFFF, $l4, ($l3 + 184) & 0xFFFFFFFF);
$t60 = C2509::f2509($l4, 0, 0, 0, ($l3 + 256) & 0xFFFFFFFF);
C2642::f2642(($l2 + 180) & 0xFFFFFFFF, 32, $t60);
$t61 = $l3 + 223; $t62 = 0; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
$t63 = $l2 + 352; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l9 = unpack('V', $__astroCompiler_M, $t63)[1];
$l11 = ($l3 + 116) & 0xFFFFFFFF;
C5931::f5931(($l3 + 64) & 0xFFFFFFFF, $l11);
$t64 = $l3 + 64; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l4 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l3 + 68; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l12 = unpack('V', $__astroCompiler_M, $t65)[1];
C1182::f1182(($l3 + 240) & 0xFFFFFFFF, $l12, $l9);
$l9 = ($l2 + 352) & 0xFFFFFFFF;
$t66 = $l3 + 196; $t67 = $l9; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 188; $t69 = ($l4 + (($l12 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l3 + 184; $t71 = $l4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l3 + 192; $t73 = ($l3 + 223) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C1427::f1427(($l3 + 240) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF, $l4);
$t74 = $l2 + 352; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
C1184::f1184(($l3 + 56) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t74)[1], 0, 0, ($l3 + 240) & 0xFFFFFFFF);
$t75 = $l2 + 352; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l4 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = $l3 + 60; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l12 = unpack('V', $__astroCompiler_M, $t76)[1];
do {
do {
$t77 = $l3 + 223; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = ord($__astroCompiler_M[$t77]);
if ($t78) { break 1; }
C1154::f1154(($l3 + 224) & 0xFFFFFFFF, $l4, 10, $l12);
break 2;
} while (false);
C5931::f5931(($l3 + 48) & 0xFFFFFFFF, $l11);
$t79 = $l3 + 48; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l11 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l3 + 52; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l13 = unpack('V', $__astroCompiler_M, $t80)[1];
C1182::f1182(($l3 + 256) & 0xFFFFFFFF, $l13, $l4);
$t81 = $l3 + 188; $t82 = ($l11 + (($l13 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 184; $t84 = $l11; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l3 + 192; $t86 = $l9; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
C1429::f1429(($l3 + 256) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF, $l4);
$t87 = $l9; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
C1184::f1184(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t87)[1], 0, 0, ($l3 + 256) & 0xFFFFFFFF);
$t88 = $l9; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l4 = unpack('V', $__astroCompiler_M, $t88)[1];
$t89 = $l3 + 44; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l3 + 196; $t91 = unpack('V', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l3 + 192; $t93 = 10; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255);
$t94 = $l3 + 188; $t95 = $l12; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l3 + 184; $t97 = 10; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255);
C1141::f1141(($l3 + 224) & 0xFFFFFFFF, $l4, ($l3 + 184) & 0xFFFFFFFF);
} while (false);
C1414::f1414(($l3 + 32) & 0xFFFFFFFF, 28, 0, 0, ($l3 + 224) & 0xFFFFFFFF, $l2);
$t98 = $l3 + 36; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l4 = unpack('V', $__astroCompiler_M, $t98)[1];
C1075::f1075(($l3 + 24) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, $l2);
$t99 = $l2 + 352; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l9 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = $l3 + 28; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l12 = unpack('V', $__astroCompiler_M, $t100)[1];
C1069::f1069(($l3 + 16) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, $l2);
$t101 = $l3 + 20; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
C1394::f1394(($l3 + 8) & 0xFFFFFFFF, $l9, 0, 0, 0, unpack('V', $__astroCompiler_M, $t101)[1], 15, $l4);
$t102 = $l2 + 352; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = $l3 + 12; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
C2777::f2777($l3, unpack('V', $__astroCompiler_M, $t102)[1], 0, 0, 7, $l12, 0, 12, unpack('V', $__astroCompiler_M, $t103)[1]);
$t104 = $l2 + 352; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l4 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = $l3 + 4; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$t106 = $l3 + 200; $t107 = unpack('V', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l3 + 196; $t109 = 21; if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255);
$t110 = $l3 + 132; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l9 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = $l3 + 188; $t112 = $l9; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l3 + 184; $t114 = 1; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l3 + 136; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$t116 = $l3 + 192; $t117 = ($l9 + (((unpack('V', $__astroCompiler_M, $t115)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
C1135::f1135(($l3 + 168) & 0xFFFFFFFF, $l4, ($l3 + 184) & 0xFFFFFFFF);
$t118 = $l2 + 352; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = C1095::f1095(unpack('V', $__astroCompiler_M, $t118)[1], $l5, $l8, $l7, $l6, $l10, ($l3 + 168) & 0xFFFFFFFF);
$t120 = $l1 + 4; $t121 = $t119; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l1; $t123 = 15; if ($t122 < 0 || $t122 + 1 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255);
break 4;
} while (false);
C11753::f11753(1094512, 40, 1107496);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 272) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
