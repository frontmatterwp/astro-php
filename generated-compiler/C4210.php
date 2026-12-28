<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4210 {
public static function f4210($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l5 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C3604::f3604($l0);
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
C5931::f5931(($l5 + 16) & 0xFFFFFFFF, $l4);
$t1 = $l5 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 0);
if ($t2) { break 1; }
$t3 = $l5 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l6 === 0);
if ($t4) { break 1; }
$t5 = $l6; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
} while (false);
$l7 = 0;
$t6 = $l0 + 296; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l6 = ord($__astroCompiler_M[$t6]);
$t7 = C3619::f3619($l6);
$l8 = $t7;
$l9 = 0;
do {
$t8 = ($l6 === 80);
if ($t8) { break 1; }
$l9 = 0;
$t9 = ($l8 === 0);
if ($t9) { break 1; }
C4112::f4112(($l5 + 24) & 0xFFFFFFFF, $l0);
$t10 = $l5 + 32; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l5 + 24; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l20 = unpack('P', $__astroCompiler_M, $t11)[1];
} while (false);
do {
$t12 = $l0 + 552; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 1);
if ($t13) { break 1; }
C4199::f4199(($l5 + 8) & 0xFFFFFFFF, $l0);
$t14 = $l5 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
} while (false);
C4211::f4211(($l5 + 56) & 0xFFFFFFFF, $l0);
$t15 = $l5 + 92; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l10 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l5 + 88; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l11 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l5 + 84; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l12 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l5 + 80; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('V', $__astroCompiler_M, $t18)[1];
do {
do {
do {
$t19 = $l5 + 56; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l8 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l8 === 0);
if ($t20) { break 1; }
$t21 = $l5 + 96; $t22 = $l8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l8 = ($l5 + 60) & 0xFFFFFFFF;
$t23 = $l8; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$l21 = unpack('P', $__astroCompiler_M, $t23)[1];
$t24 = $l5 + 100; $t25 = $l21; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l8 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l5 + 108; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = ($l21 & 0xFFFFFFFF);
if ($t29) { break 2; }
} while (false);
$l13 = 0;
$l14 = 255;
$l15 = 0;
break 2;
} while (false);
C4045::f4045(($l5 + 112) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF, 0);
$t30 = $l5 + 128; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l15 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l5 + 124; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l13 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l5 + 120; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l14 = ord($__astroCompiler_M[$t32]);
$t33 = $l5 + 96; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l8 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l5 + 100; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l16 = __mul32((unpack('V', $__astroCompiler_M, $t34)[1]), 24);
$l17 = ($l8 + $l16) & 0xFFFFFFFF;
$t35 = $l5 + 140; $t36 = $l17; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l18 = ($l0 + 320) & 0xFFFFFFFF;
$l19 = ($l8 + 24) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t37 = ($l16 === 0);
if ($t37) { break 1; }
$t38 = $l8 + 8; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = ((ord($__astroCompiler_M[$t38])) !== 255);
if ($t39) { break 2; }
$l17 = $l19;
} while (false);
$t40 = $l5 + 136; $t41 = $l17; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C3743::f3743(($l5 + 136) & 0xFFFFFFFF);
break 3;
} while (false);
$t42 = $l8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l8 + 4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = C4212::f4212(unpack('V', $__astroCompiler_M, $t42)[1], unpack('V', $__astroCompiler_M, $t43)[1]);
C3573::f3573($l18, $t44);
$l16 = ($l16 + 4294967272) & 0xFFFFFFFF;
$l19 = ($l19 + 24) & 0xFFFFFFFF;
$l8 = ($l8 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = C4213::f4213($l0);
$l16 = $t45;
C3735::f3735($l0, $l3, 65, 1);
$t46 = $l0 + 544; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l17 = unpack('V', $__astroCompiler_M, $t46)[1];
do {
$t47 = $l6;
if ($t47) { break 1; }
$l12 = 0;
$l6 = 4;
$l11 = 0;
$l10 = $l17;
} while (false);
$t48 = $l0 + 548; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l19 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l3 + 16; if ($t49 < 0 || $t49 + 2 > $__astroCompiler_N) __oob($t49);
$l3 = (ord($__astroCompiler_M[$t49]) | (ord($__astroCompiler_M[$t49 + 1]) << 8));
do {
do {
do {
$t50 = $l17 + 8; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l8 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l8 + 16; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l0 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l0 < 100);
if ($t52) { break 1; }
$l0 = (($l0 + 4294967196) & 0xFFFFFFFF) & 4294967292;
$t53 = $l8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = ($l0 < (unpack('V', $__astroCompiler_M, $t53)[1]));
if ($t54) { break 1; }
$t55 = $l8 + 16; $t56 = $l0; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 2;
} while (false);
$t57 = C7214::f7214($l17, 4, 100);
$l0 = $t57;
$t58 = ($l0 === 0);
if ($t58) { break 2; }
} while (false);
$t59 = $l0 + 4; $t60 = $l19; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0; $t62 = $l1; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l4; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 8; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l4 + 8; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 16; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l0 + 32; $t70 = $l9; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0 + 24; $t72 = $l20; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l5 + 36; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 36; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l5 + 44; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 44; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l0 + 98; $t80 = $l3 & 1; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255);
$t81 = $l0 + 97; $t82 = ($l3 >> (6 & 31)) & 1; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
$t83 = $l0 + 96; $t84 = $l2; if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255);
$t85 = $l0 + 88; $t86 = 4294967295; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l0 + 84; $t88 = $l16; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 80; $t90 = $l10; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 76; $t92 = $l11; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0 + 72; $t94 = $l12; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0 + 68; $t96 = $l6; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l0 + 64; $t98 = $l15; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0 + 60; $t100 = $l13; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0 + 56; $t102 = $l14; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255);
$t103 = $l0 + 52; $t104 = $l7; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 144) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
