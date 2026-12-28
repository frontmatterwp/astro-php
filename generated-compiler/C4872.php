<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4872 {
public static function f4872($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 336) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = (((int)(($l1 < (1000.0)))) === 0);
if ($t0) { break 1; }
$t1 = (($l1 - (__ftrunc($l1))) != (0.0));
if ($t1) { break 1; }
C7065::f7065($l2, ($l2 + 207) & 0xFFFFFFFF, $l1);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C5201::f5201(($l0 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
$t4 = $l0 + 168; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 372; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
C7065::f7065(($l2 + 192) & 0xFFFFFFFF, ($l2 + 207) & 0xFFFFFFFF, $l1);
do {
$t7 = $l2 + 192; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 196; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = C7186::f7186($l3, $l4, 1140583, 2);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
C4854::f4854(($l2 + 184) & 0xFFFFFFFF, $l3, $l4, 1, 1140588);
$t11 = $l2 + 188; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 184; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
} while (false);
C4728::f4728(($l2 + 232) & 0xFFFFFFFF, $l3, $l4, 1140604, 2, 1140606, 1, 1);
do {
do {
do {
$t13 = (($l1 - (__ftrunc($l1))) == (0.0));
if ($t13) { break 1; }
C3367::f3367(($l2 + 176) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t14 = $l2 + 176; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 180; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C7186::f7186(unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1], 1140607, 2);
$t17 = ($t16 === 0);
if ($t17) { break 2; }
C3367::f3367(($l2 + 168) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t18 = $l2 + 172; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l4 <= 1);
if ($t19) { break 2; }
$t20 = $l2 + 168; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$l3 = 2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l4 === $l3);
if ($t21) { break 3; }
do {
$t22 = (($l5 + $l3) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) !== 48);
if ($t23) { break 1; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C3367::f3367(($l2 + 160) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t24 = $l2 + 160; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 164; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C4854::f4854(($l2 + 152) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t24)[1], unpack('V', $__astroCompiler_M, $t25)[1], $l3, 1140612);
$t26 = $l2 + 156; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 252; $t28 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 152; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l2 + 248; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l3 = ((($l4 + $l3) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t32 = $l2 + 276; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C1165::f1165(($l2 + 144) & 0xFFFFFFFF, ($l2 + 288) & 0xFFFFFFFF, $l3);
$t34 = $l2 + 148; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l3 = unpack('V', $__astroCompiler_M, $t34)[1];
C3367::f3367(($l2 + 136) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t35 = $l2 + 140; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((((($l4 + $l3) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF) >= (unpack('V', $__astroCompiler_M, $t35)[1]));
if ($t36) { break 2; }
$t37 = $l2 + 300; $t38 = 13; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 292; $t40 = 10; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 296; $t42 = ($l2 + 276) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 288; $t44 = ($l2 + 248) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
C4873::f4873(($l2 + 260) & 0xFFFFFFFF, 1048728, ($l2 + 288) & 0xFFFFFFFF);
C4707::f4707(($l2 + 232) & 0xFFFFFFFF);
$t45 = $l2 + 268; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l2 + 240; $t47 = unpack('V', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 260; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l2 + 232; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
break 2;
} while (false);
C11869::f11869(($l2 + 112) & 0xFFFFFFFF, $l1);
$t51 = $l2 + 120; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$l3 = (int)(($l1 >= (0.0)));
$l4 = (int)(($l1 > (3.4028236692093843E+38)));
$t52 = $l2 + 296; $t53 = ($l4) ? -1 : (($l3) ? (unpack('P', $__astroCompiler_M, $t51)[1]) : 0); if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l2 + 112; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l2 + 288; $t56 = ($l4) ? -1 : (($l3) ? (unpack('P', $__astroCompiler_M, $t54)[1]) : 0); if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l2 + 280; $t58 = 202; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l2 + 276; $t60 = ($l2 + 288) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
C4873::f4873(($l2 + 260) & 0xFFFFFFFF, 1048622, ($l2 + 276) & 0xFFFFFFFF);
$t61 = $l2 + 268; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l3 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l2 + 256; $t63 = $l3; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 260; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l2 + 248; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
C3367::f3367(($l2 + 128) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
do {
$t67 = $l2 + 132; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = ($l3 < (unpack('V', $__astroCompiler_M, $t67)[1]));
if ($t68) { break 1; }
C20::f20(($l2 + 248) & 0xFFFFFFFF);
break 2;
} while (false);
$t69 = $l2 + 256; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l2 + 296; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 248; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l2 + 288; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
C4707::f4707(($l2 + 232) & 0xFFFFFFFF);
$t75 = $l2 + 296; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l2 + 240; $t77 = unpack('V', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l2 + 288; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l2 + 232; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
break 2;
} while (false);
C3367::f3367(($l2 + 104) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t81 = $l2 + 104; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l2 + 108; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = C7178::f7178(unpack('V', $__astroCompiler_M, $t81)[1], unpack('V', $__astroCompiler_M, $t82)[1], 48);
$t84 = ($t83 === 0);
if ($t84) { break 1; }
C3367::f3367(($l2 + 96) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t85 = $l2 + 96; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l3 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l2 + 276; $t87 = $l3; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l2 + 100; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l2 + 280; $t90 = ($l3 + (unpack('V', $__astroCompiler_M, $t88)[1])) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2 + 288; $t92 = 0; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
C4731::f4731(($l2 + 88) & 0xFFFFFFFF, ($l2 + 276) & 0xFFFFFFFF, ($l2 + 288) & 0xFFFFFFFF);
$t93 = $l2 + 88; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = (((unpack('V', $__astroCompiler_M, $t93)[1]) & 1) === 0);
if ($t94) { break 1; }
$t95 = $l2 + 92; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l3 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = $l2 + 284; $t97 = $l3; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
C3367::f3367(($l2 + 80) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t98 = $l2 + 84; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l4 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l2 + 80; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l5 = unpack('V', $__astroCompiler_M, $t99)[1];
C3367::f3367(($l2 + 72) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t100 = $l2 + 76; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l6 = ((unpack('V', $__astroCompiler_M, $t100)[1]) - $l3) & 0xFFFFFFFF;
C972::f972(($l2 + 64) & 0xFFFFFFFF, 0, $l6, $l5, $l4);
$t101 = $l2 + 64; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l7 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = ($l7 === 0);
if ($t102) { break 3; }
$t103 = $l2 + 68; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l4 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = $l2 + 248; $t105 = $l7; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l2 + 252; $t107 = $l4; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
C1165::f1165(($l2 + 56) & 0xFFFFFFFF, ($l2 + 288) & 0xFFFFFFFF, $l3);
$t108 = $l2 + 60; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l3 = unpack('V', $__astroCompiler_M, $t108)[1];
C3367::f3367(($l2 + 48) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t109 = $l2 + 52; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$t110 = ((((($l4 + $l3) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF) >= (unpack('V', $__astroCompiler_M, $t109)[1]));
if ($t110) { break 1; }
$t111 = $l2 + 300; $t112 = 13; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l2 + 292; $t114 = 10; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l2 + 296; $t116 = ($l2 + 284) & 0xFFFFFFFF; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l2 + 288; $t118 = ($l2 + 248) & 0xFFFFFFFF; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
C4873::f4873(($l2 + 260) & 0xFFFFFFFF, 1048639, ($l2 + 288) & 0xFFFFFFFF);
C4707::f4707(($l2 + 232) & 0xFFFFFFFF);
$t119 = $l2 + 268; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l2 + 240; $t121 = unpack('V', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l2 + 260; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l2 + 232; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
} while (false);
C3367::f3367(($l2 + 40) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t125 = $l2 + 40; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$t126 = $l2 + 44; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
C4684::f4684(($l2 + 260) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t125)[1], unpack('V', $__astroCompiler_M, $t126)[1], 46);
do {
$t127 = $l2 + 260; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l4 = unpack('V', $__astroCompiler_M, $t127)[1];
$t128 = ($l4 === 0);
if ($t128) { break 1; }
$t129 = $l2 + 264; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l8 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = $l2 + 268; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$t131 = $l2 + 272; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
C4684::f4684(($l2 + 288) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t130)[1], unpack('V', $__astroCompiler_M, $t131)[1], 101);
$t132 = $l2 + 288; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l7 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = ($l7 === 0);
if ($t133) { break 1; }
$t134 = $l2 + 296; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l3 = unpack('V', $__astroCompiler_M, $t134)[1];
$t135 = $l2 + 300; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l5 = unpack('V', $__astroCompiler_M, $t135)[1];
$t136 = $l2 + 292; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$l6 = unpack('V', $__astroCompiler_M, $t136)[1];
$t137 = $l2 + 280; $t138 = $l8; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l2 + 276; $t140 = $l4; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l2 + 252; $t142 = $l6; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l2 + 248; $t144 = $l7; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$l7 = 0;
do {
do {
do {
$t145 = $l5;
if ($t145 === 0) { break 9; } elseif ($t145 === 1) { break 1; } else { break 2; }
} while (false);
$l7 = 1;
$t146 = $l3; if ($t146 < 0 || $t146 + 1 > $__astroCompiler_N) __oob($t146);
$l4 = ord($__astroCompiler_M[$t146]);
$t147 = ($l4 + 4294967253) & 0xFFFFFFFF;
if ($t147 === 0) { break 8; } elseif ($t147 === 1) { break 2; } elseif ($t147 === 2) { break 8; } else { break 2; }
} while (false);
$t148 = $l3; if ($t148 < 0 || $t148 + 1 > $__astroCompiler_N) __oob($t148);
$l4 = ord($__astroCompiler_M[$t148]);
} while (false);
do {
do {
do {
do {
$t149 = (($l4 & 255) + 4294967253) & 0xFFFFFFFF;
if ($t149 === 0) { break 2; } elseif ($t149 === 1) { break 3; } elseif ($t149 === 2) { break 1; } else { break 3; }
} while (false);
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
do {
$t150 = ($l5 < 9);
if ($t150) { break 1; }
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t151 = ($l7 === 0);
if ($t151) { break 5; }
do {
$l9 = __mul64((__s32($l4)), 10);
$l4 = ($l9 & 0xFFFFFFFF);
$t152 = ((((__shru64($l9, 32)) & 0xFFFFFFFF)) === ((__s32($l4) >> (31 & 31)) & 0xFFFFFFFF));
if ($t152) { break 1; }
$l4 = 3;
break 11;
} while (false);
$t153 = $l3; if ($t153 < 0 || $t153 + 1 > $__astroCompiler_N) __oob($t153);
$l5 = ((ord($__astroCompiler_M[$t153])) + 4294967248) & 0xFFFFFFFF;
$t154 = ($l5 > 9);
if ($t154) { break 9; }
do {
$t155 = (int)((__s32($l4) < __s32($l5)));
$l4 = ($l4 - $l5) & 0xFFFFFFFF;
$t156 = (($t155 ^ ((int)((__s32($l4) < __s32(0))))) === 0);
if ($t156) { break 1; }
$l7 = 3;
break 12;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t157 = ($l7 === 0);
if ($t157) { break 4; }
$t158 = $l3; if ($t158 < 0 || $t158 + 1 > $__astroCompiler_N) __oob($t158);
$l5 = ((ord($__astroCompiler_M[$t158])) + 4294967248) & 0xFFFFFFFF;
$t159 = ($l5 > 9);
if ($t159) { break 8; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l4 = ((__mul32($l4, 10)) - $l5) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
do {
$t160 = ($l5 < 8);
if ($t160) { break 1; }
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t161 = ($l5 === 0);
if ($t161) { break 3; }
do {
$l9 = __mul64((__s32($l4)), 10);
$l7 = ($l9 & 0xFFFFFFFF);
$t162 = ((((__shru64($l9, 32)) & 0xFFFFFFFF)) === ((__s32($l7) >> (31 & 31)) & 0xFFFFFFFF));
if ($t162) { break 1; }
$l4 = 2;
break 9;
} while (false);
$t163 = $l3; if ($t163 < 0 || $t163 + 1 > $__astroCompiler_N) __oob($t163);
$l4 = ((ord($__astroCompiler_M[$t163])) + 4294967248) & 0xFFFFFFFF;
$t164 = ($l4 > 9);
if ($t164) { break 7; }
do {
$t165 = (int)((__s32($l4) < __s32(0)));
$l4 = ($l7 + $l4) & 0xFFFFFFFF;
$t166 = (($t165 ^ ((int)((__s32($l4) < __s32($l7))))) === 0);
if ($t166) { break 1; }
$l7 = 2;
break 10;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t167 = ($l5 === 0);
if ($t167) { break 2; }
$t168 = $l3; if ($t168 < 0 || $t168 + 1 > $__astroCompiler_N) __oob($t168);
$l7 = ((ord($__astroCompiler_M[$t168])) + 4294967248) & 0xFFFFFFFF;
$t169 = ($l7 > 9);
if ($t169) { break 6; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l7 + (__mul32($l4, 10))) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l4 - $l6) & 0xFFFFFFFF;
$t170 = $l2 + 284; $t171 = $l3; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
C4691::f4691(($l2 + 32) & 0xFFFFFFFF, ($l2 + 288) & 0xFFFFFFFF, $l3);
$t172 = $l2 + 36; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$l3 = unpack('V', $__astroCompiler_M, $t172)[1];
C3367::f3367(($l2 + 24) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t173 = $l2 + 28; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$t174 = ((((($l3 + (($l8 + $l6) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF) >= (unpack('V', $__astroCompiler_M, $t173)[1]));
if ($t174) { break 1; }
$t175 = $l2 + 308; $t176 = 6; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l2 + 300; $t178 = 10; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255); $__astroCompiler_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroCompiler_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroCompiler_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$t179 = $l2 + 292; $t180 = 10; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l2 + 304; $t182 = ($l2 + 284) & 0xFFFFFFFF; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l2 + 296; $t184 = ($l2 + 248) & 0xFFFFFFFF; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l2 + 288; $t186 = ($l2 + 276) & 0xFFFFFFFF; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
C4873::f4873(($l2 + 260) & 0xFFFFFFFF, 1048638, ($l2 + 288) & 0xFFFFFFFF);
C4707::f4707(($l2 + 232) & 0xFFFFFFFF);
$t187 = $l2 + 268; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$t188 = $l2 + 240; $t189 = unpack('V', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255); $__astroCompiler_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroCompiler_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroCompiler_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l2 + 260; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
$t191 = $l2 + 232; $t192 = unpack('P', $__astroCompiler_M, $t190)[1]; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
__st64($__astroCompiler_M, $t191, $t192);
} while (false);
C3367::f3367(($l2 + 16) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t193 = $l2 + 16; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$t194 = $l2 + 20; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
C5201::f5201(($l0 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t193)[1], unpack('V', $__astroCompiler_M, $t194)[1]);
C3367::f3367(($l2 + 8) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t195 = $l2 + 8; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$l3 = unpack('V', $__astroCompiler_M, $t195)[1];
$t196 = $l2 + 288; $t197 = $l3; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l2 + 12; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$t199 = $l2 + 292; $t200 = ($l3 + (unpack('V', $__astroCompiler_M, $t198)[1])) & 0xFFFFFFFF; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255); $__astroCompiler_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroCompiler_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroCompiler_M[$t199 + 3] = chr(($t200 >> 24) & 255);
do {
$t201 = C4732::f4732(($l2 + 288) & 0xFFFFFFFF);
$t202 = $t201;
if ($t202) { break 1; }
$t203 = $l0 + 168; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$t204 = $l0 + 372; $t205 = unpack('V', $__astroCompiler_M, $t203)[1]; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
} while (false);
C4707::f4707(($l2 + 232) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 336) & 0xFFFFFFFF;
return;
} while (false);
C11805::f11805($l5, $l4, 0, $l6, 1140628);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 1;
break 2;
} while (false);
$t206 = $l3; if ($t206 < 0 || $t206 + 1 > $__astroCompiler_N) __oob($t206);
$l7 = ((((((ord($__astroCompiler_M[$t206])) + 4294967248) & 0xFFFFFFFF) & 255) < 10)) ? $l4 : 1;
} while (false);
$t207 = $l2 + 288; $t208 = $l7; if ($t207 < 0 || $t207 + 1 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255);
C11813::f11813(1140112, 43, ($l2 + 288) & 0xFFFFFFFF, 1140172, 1140644);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
