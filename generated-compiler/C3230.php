<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3230 {
public static function f3230($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 256) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C3292::f3292($l4, $l1, $l4);
do {
$t0 = $l0 + 60; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 61; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (((ord($__astroCompiler_M[$t2])) & 1) === 0);
if ($t3) { break 1; }
$t4 = $l3 + 112; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 104; $t7 = 17179869184; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l3 + 124; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 116; $t11 = 17179869184; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l1 + 84; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$t13 = $l4 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = ((unpack('V', $__astroCompiler_M, $t13)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l4 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0 + 62; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l7 = (ord($__astroCompiler_M[$t15])) & 1;
$l8 = 0;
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
$t16 = ($l6 === 0);
if ($t16) { break 1; }
$t17 = $l4; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) + 4294967295) & 0xFFFFFFFF;
if ($t18 === 0) { break 3; } elseif ($t18 === 1) { break 4; } elseif ($t18 === 2) { break 2; } else { break 8; }
} while (false);
$t19 = $l3 + 124; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l3 + 252; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l3 + 116; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 240; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l3 + 248; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
do {
do {
$t27 = $l4;
if ($t27) { break 1; }
C899::f899(($l3 + 240) & 0xFFFFFFFF);
$l0 = 255;
break 2;
} while (false);
$t28 = $l3 + 240; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l0 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l3 + 244; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l6 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l3 + 248; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l9 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l2 + 352; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l10 = unpack('V', $__astroCompiler_M, $t31)[1];
C1137::f1137(($l3 + 208) & 0xFFFFFFFF, $l9, $l10);
$t32 = $l3 + 156; $t33 = ($l6 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 152; $t35 = $l0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l3 + 148; $t37 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 144; $t39 = $l6; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C1358::f1358(($l3 + 208) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, $l4);
$l0 = 0;
C2755::f2755(($l3 + 48) & 0xFFFFFFFF, $l10, 0, 0, ($l3 + 208) & 0xFFFFFFFF);
$t40 = $l2 + 352; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 52; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C1395::f1395(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t40)[1], 0, 0, 25, unpack('V', $__astroCompiler_M, $t41)[1]);
$t42 = $l2 + 352; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l3 + 44; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
C1155::f1155(($l3 + 144) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t42)[1], 6, unpack('V', $__astroCompiler_M, $t43)[1]);
$t44 = C2757::f2757(($l3 + 144) & 0xFFFFFFFF, $l2);
$l9 = $t44;
} while (false);
do {
$t45 = ($l8 === 0);
if ($t45) { break 1; }
$t46 = $l8; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = (unpack('V', $__astroCompiler_M, $t46)[1]) + 44; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C5931::f5931(($l3 + 32) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t47)[1]) + 8) & 0xFFFFFFFF);
$t48 = $l3 + 32; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l6 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l3 + 36; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l10 = unpack('V', $__astroCompiler_M, $t49)[1];
C1312::f1312(($l3 + 144) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, 0, 0);
$t50 = $l3 + 172; $t51 = $l2; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l3 + 168; $t53 = ($l6 + (__mul32($l10, 48))) & 0xFFFFFFFF; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 164; $t55 = $l6; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C3211::f3211(($l3 + 144) & 0xFFFFFFFF);
C1336::f1336(($l3 + 144) & 0xFFFFFFFF);
$t56 = $l3 + 112; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = ((unpack('V', $__astroCompiler_M, $t56)[1]) === 0);
if ($t57) { break 5; }
$t58 = $l8; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = (unpack('V', $__astroCompiler_M, $t58)[1]) + 52; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l6 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = ($l6 === 0);
if ($t60) { break 6; }
$l2 = ($l6 + 24) & 0xFFFFFFFF;
C5931::f5931(($l3 + 24) & 0xFFFFFFFF, $l2);
$t61 = $l3 + 24; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l3 + 28; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = C2756::f2756(unpack('V', $__astroCompiler_M, $t61)[1], unpack('V', $__astroCompiler_M, $t62)[1]);
$l6 = $t63;
$t64 = $l3 + 112; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = $l3 + 216; $t66 = unpack('V', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l3 + 104; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l3 + 208; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
C1463::f1463(($l3 + 144) & 0xFFFFFFFF, $l2, $l6, $l6, ($l3 + 208) & 0xFFFFFFFF);
C1517::f1517(($l3 + 144) & 0xFFFFFFFF);
$t70 = ($l4 === 0);
if ($t70) { break 10; }
C2730::f2730($l5, 0, $l0, $l9);
break 10;
} while (false);
do {
$t71 = $l3 + 112; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = ((unpack('V', $__astroCompiler_M, $t71)[1]) === 0);
if ($t72) { break 1; }
$t73 = C3442::f3442(($l2 + 224) & 0xFFFFFFFF, 69);
$l10 = $t73;
$t74 = $l3 + 112; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l3 + 136; $t76 = unpack('V', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l3 + 104; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l3 + 128; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
do {
do {
$t80 = $l1 + 56; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$t81 = ((ord($__astroCompiler_M[$t80])) !== 255);
if ($t81) { break 1; }
$t82 = $l2 + 352; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l6 = unpack('V', $__astroCompiler_M, $t82)[1];
C1139::f1139(($l3 + 240) & 0xFFFFFFFF, $l6, ($l3 + 128) & 0xFFFFFFFF);
$l11 = 0;
break 2;
} while (false);
C1018::f1018(($l3 + 192) & 0xFFFFFFFF, $l2, 1095464, 4, $l10, 1);
C1074::f1074(($l3 + 16) & 0xFFFFFFFF, ($l3 + 192) & 0xFFFFFFFF, $l2);
$t83 = $l3 + 208; $t84 = 0; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l3 + 216; $t86 = 0; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255);
$t87 = $l3 + 224; $t88 = 4294967295; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l3 + 20; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l3 + 220; $t91 = unpack('V', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l2 + 352; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l6 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l3 + 156; $t94 = $l6; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 152; $t96 = 0; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l3 + 144; $t98 = 4; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = C1108::f1108($l6, ($l3 + 144) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF);
$l11 = $t99;
$t100 = $l2 + 352; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l8 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = C3176::f3176(($l3 + 192) & 0xFFFFFFFF, $l2);
C1395::f1395(($l3 + 8) & 0xFFFFFFFF, $l8, 0, 0, 15, $t101);
$t102 = $l3 + 144; $t103 = 6; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
$t104 = $l3 + 128; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l3 + 160; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l3 + 132; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l6 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = $l3 + 156; $t109 = $l6; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l3 + 152; $t111 = $l6; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l3 + 12; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = $l3 + 148; $t114 = unpack('V', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l3 + 136; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$t116 = $l3 + 164; $t117 = ($l6 + (((unpack('V', $__astroCompiler_M, $t115)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
C2409::f2409(($l3 + 228) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF);
$t118 = $l3 + 232; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = (((unpack('V', $__astroCompiler_M, $t118)[1]) & 1) ? (($l3 + 236) & 0xFFFFFFFF) : (($l3 + 228) & 0xFFFFFFFF)); if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
C1137::f1137(($l3 + 240) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t119)[1], $l8);
C1456::f1456(($l3 + 240) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, $l4);
$t120 = $l2 + 352; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l6 = unpack('V', $__astroCompiler_M, $t120)[1];
} while (false);
$t121 = $l3 + 220; $t122 = $l6; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l3 + 216; $t124 = 0; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l3 + 208; $t126 = 4; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = C1100::f1100($l6, 0, ($l3 + 208) & 0xFFFFFFFF, $l11);
$t128 = C3178::f3178(($l3 + 240) & 0xFFFFFFFF, $t127, $l10, $l2);
$l6 = $t128;
do {
$t129 = ($l4 === 0);
if ($t129) { break 1; }
C1038::f1038(($l3 + 144) & 0xFFFFFFFF, $l5, 0, 0);
$t130 = $l3 + 184; $t131 = $l9; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l3 + 180; $t133 = $l0; if ($t132 < 0 || $t132 + 1 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255);
$t134 = $l3 + 176; $t135 = $l6; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l3 + 172; $t137 = 1; if ($t136 < 0 || $t136 + 1 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255);
$t138 = $l3 + 164; $t139 = 8589934592; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
C3222::f3222(($l3 + 144) & 0xFFFFFFFF);
C3218::f3218(($l3 + 144) & 0xFFFFFFFF);
break 11;
} while (false);
C2730::f2730($l5, 0, 1, $l6);
break 10;
} while (false);
do {
$t140 = ($l4 === 0);
if ($t140) { break 1; }
C2730::f2730($l5, 0, $l0, $l9);
} while (false);
C899::f899(($l3 + 104) & 0xFFFFFFFF);
break 9;
} while (false);
$t141 = (($l4 + 4) & 0xFFFFFFFF); if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
C2754::f2754(((unpack('V', $__astroCompiler_M, $t141)[1]) + 24) & 0xFFFFFFFF, ($l3 + 116) & 0xFFFFFFFF, $l2);
break 6;
} while (false);
do {
$t142 = (($l4 + 4) & 0xFFFFFFFF); if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l0 = unpack('V', $__astroCompiler_M, $t142)[1];
$t143 = $l0 + 41; if ($t143 < 0 || $t143 + 1 > $__astroCompiler_N) __oob($t143);
$t144 = ((ord($__astroCompiler_M[$t143])) === 0);
if ($t144) { break 1; }
C2754::f2754(($l0 + 24) & 0xFFFFFFFF, ($l3 + 116) & 0xFFFFFFFF, $l2);
break 6;
} while (false);
$l8 = ($l0 + 32) & 0xFFFFFFFF;
break 5;
} while (false);
$l9 = ($l4 + 4) & 0xFFFFFFFF;
$t145 = $l9; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l0 = unpack('V', $__astroCompiler_M, $t145)[1];
$t146 = $l0 + 24; if ($t146 < 0 || $t146 + 1 > $__astroCompiler_N) __oob($t146);
$t147 = ((ord($__astroCompiler_M[$t146])) === 65);
if ($t147) { break 4; }
$t148 = $l0 + 36; if ($t148 < 0 || $t148 + 1 > $__astroCompiler_N) __oob($t148);
$l10 = ord($__astroCompiler_M[$t148]);
$t149 = $l0 + 36; $t150 = 255; if ($t149 < 0 || $t149 + 1 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255);
do {
$t151 = ($l10 === 255);
if ($t151) { break 1; }
$t152 = $l0 + 40; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$l12 = unpack('V', $__astroCompiler_M, $t152)[1];
do {
do {
do {
do {
do {
$t153 = $l9; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l0 = unpack('V', $__astroCompiler_M, $t153)[1];
$t154 = $l0 + 24; if ($t154 < 0 || $t154 + 1 > $__astroCompiler_N) __oob($t154);
$t155 = ord($__astroCompiler_M[$t154]);
if ($t155 === 0) { break 4; } elseif ($t155 === 1) { break 4; } elseif ($t155 === 2) { break 4; } elseif ($t155 === 3) { break 4; } elseif ($t155 === 4) { break 4; } elseif ($t155 === 5) { break 4; } elseif ($t155 === 6) { break 4; } elseif ($t155 === 7) { break 4; } elseif ($t155 === 8) { break 4; } elseif ($t155 === 9) { break 4; } elseif ($t155 === 10) { break 4; } elseif ($t155 === 11) { break 4; } elseif ($t155 === 12) { break 4; } elseif ($t155 === 13) { break 4; } elseif ($t155 === 14) { break 4; } elseif ($t155 === 15) { break 4; } elseif ($t155 === 16) { break 4; } elseif ($t155 === 17) { break 4; } elseif ($t155 === 18) { break 4; } elseif ($t155 === 19) { break 4; } elseif ($t155 === 20) { break 4; } elseif ($t155 === 21) { break 4; } elseif ($t155 === 22) { break 4; } elseif ($t155 === 23) { break 4; } elseif ($t155 === 24) { break 4; } elseif ($t155 === 25) { break 4; } elseif ($t155 === 26) { break 4; } elseif ($t155 === 27) { break 4; } elseif ($t155 === 28) { break 4; } elseif ($t155 === 29) { break 4; } elseif ($t155 === 30) { break 4; } elseif ($t155 === 31) { break 4; } elseif ($t155 === 32) { break 4; } elseif ($t155 === 33) { break 4; } elseif ($t155 === 34) { break 4; } elseif ($t155 === 35) { break 4; } elseif ($t155 === 36) { break 4; } elseif ($t155 === 37) { break 4; } elseif ($t155 === 38) { break 4; } elseif ($t155 === 39) { break 4; } elseif ($t155 === 40) { break 1; } elseif ($t155 === 41) { break 1; } elseif ($t155 === 42) { break 1; } elseif ($t155 === 43) { break 1; } elseif ($t155 === 44) { break 1; } elseif ($t155 === 45) { break 1; } elseif ($t155 === 46) { break 1; } elseif ($t155 === 47) { break 1; } elseif ($t155 === 48) { break 4; } elseif ($t155 === 49) { break 4; } elseif ($t155 === 50) { break 4; } elseif ($t155 === 51) { break 1; } elseif ($t155 === 52) { break 1; } elseif ($t155 === 53) { break 1; } elseif ($t155 === 54) { break 1; } elseif ($t155 === 55) { break 1; } elseif ($t155 === 56) { break 1; } elseif ($t155 === 57) { break 1; } elseif ($t155 === 58) { break 1; } elseif ($t155 === 59) { break 1; } elseif ($t155 === 60) { break 1; } elseif ($t155 === 61) { break 1; } elseif ($t155 === 62) { break 1; } elseif ($t155 === 63) { break 1; } elseif ($t155 === 64) { break 2; } elseif ($t155 === 65) { break 3; } else { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t156 = $l0 + 28; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$l0 = unpack('V', $__astroCompiler_M, $t156)[1];
$t157 = $l0 + 8; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
$t158 = $l3 + 144; $t159 = unpack('P', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
$t160 = $l0 + 16; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$t161 = $l3 + 152; $t162 = unpack('V', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
C3177::f3177(($l3 + 72) & 0xFFFFFFFF, 0, 0, ($l3 + 144) & 0xFFFFFFFF, $l2);
$t163 = $l3 + 76; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$l0 = unpack('V', $__astroCompiler_M, $t163)[1];
$l11 = 49;
break 3;
} while (false);
C11769::f11769(1097456, 193, 1097552);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t164 = C2358::f2358(($l0 + 24) & 0xFFFFFFFF);
$l0 = $t164;
$t165 = C2640::f2640($l0, $l2);
$l13 = $t165;
$t166 = $l2 + 352; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
C2616::f2616(($l3 + 96) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t166)[1]);
$t167 = $l3 + 100; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l0 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = $l3 + 96; if ($t168 < 0 || $t168 + 1 > $__astroCompiler_N) __oob($t168);
$l11 = ord($__astroCompiler_M[$t168]);
do {
$t169 = ($l13 === 0);
if ($t169) { break 1; }
C2641::f2641(($l3 + 144) & 0xFFFFFFFF, $l11, $l0, $l2);
$t170 = $l3 + 156; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$l0 = unpack('V', $__astroCompiler_M, $t170)[1];
$t171 = $l3 + 152; if ($t171 < 0 || $t171 + 1 > $__astroCompiler_N) __oob($t171);
$l11 = ord($__astroCompiler_M[$t171]);
$t172 = $l3 + 144; if ($t172 < 0 || $t172 + 1 > $__astroCompiler_N) __oob($t172);
$t173 = $l3 + 148; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
C2642::f2642(($l3 + 116) & 0xFFFFFFFF, ord($__astroCompiler_M[$t172]), unpack('V', $__astroCompiler_M, $t173)[1]);
} while (false);
$t174 = $l2 + 352; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$l13 = unpack('V', $__astroCompiler_M, $t174)[1];
C2471::f2471(($l3 + 88) & 0xFFFFFFFF, $l13, 0, 0);
$t175 = $l3 + 92; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
C1391::f1391(($l3 + 80) & 0xFFFFFFFF, $l13, 0, 0, 27, unpack('V', $__astroCompiler_M, $t175)[1], $l11, $l0);
$l11 = 48;
$t176 = $l3 + 84; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l0 = unpack('V', $__astroCompiler_M, $t176)[1];
} while (false);
C2753::f2753(($l3 + 64) & 0xFFFFFFFF, $l11, $l0, $l10, $l12, $l2);
$t177 = $l3 + 68; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$l0 = unpack('V', $__astroCompiler_M, $t177)[1];
$t178 = $l9; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$t179 = (unpack('V', $__astroCompiler_M, $t178)[1]) + 50; if ($t179 < 0 || $t179 + 1 > $__astroCompiler_N) __oob($t179);
$t180 = ord($__astroCompiler_M[$t179]);
if ($t180) { break 4; }
C2642::f2642(($l3 + 104) & 0xFFFFFFFF, 6, $l0);
break 5;
} while (false);
$t181 = ($l7 === 0);
if ($t181) { break 4; }
$t182 = $l9; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$t183 = C2639::f2639(((unpack('V', $__astroCompiler_M, $t182)[1]) + 24) & 0xFFFFFFFF);
$l0 = $t183;
$t184 = ($l0 === 0);
if ($t184) { break 4; }
$t185 = C2640::f2640($l0, $l2);
$t186 = ($t185 === 0);
if ($t186) { break 4; }
$t187 = $l2 + 352; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
C2616::f2616(($l3 + 56) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t187)[1]);
$t188 = $l3 + 56; if ($t188 < 0 || $t188 + 1 > $__astroCompiler_N) __oob($t188);
$t189 = $l3 + 60; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
C2642::f2642(($l3 + 116) & 0xFFFFFFFF, ord($__astroCompiler_M[$t188]), unpack('V', $__astroCompiler_M, $t189)[1]);
break 4;
} while (false);
C899::f899(($l3 + 104) & 0xFFFFFFFF);
break 5;
} while (false);
C11809::f11809(1097440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t190 = $l2 + 352; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
C1155::f1155(($l3 + 144) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t190)[1], 6, $l0);
$t191 = C2757::f2757(($l3 + 144) & 0xFFFFFFFF, $l2);
$t192 = $l9; $t193 = $t191; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l4; $t195 = 0; if ($t194 < 0 || $t194 + 1 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255);
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 256) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
