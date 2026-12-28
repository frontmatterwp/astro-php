<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4271 {
public static function f4271($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l19 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l20 = unpack('P', $__astroCompiler_M, $t1)[1];
C4298::f4298(($l4 + 32) & 0xFFFFFFFF, $l1);
$l5 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l6 = ($l19 & 0xFFFFFFFF);
$l7 = ($l20 & 0xFFFFFFFF);
$l8 = 0;
do {
do {
do {
do {
$t2 = $l1 + 552; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 1);
if ($t3) { break 1; }
$t4 = $l4 + 32; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l9 = ord($__astroCompiler_M[$t4]);
$t5 = (($l9 & 255) === 2);
if ($t5) { break 1; }
$l10 = $l7;
$l11 = $l5;
$l12 = $l6;
$t6 = (($l6 & 255) !== 72);
if ($t6) { break 2; }
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l12 = ((unpack('P', $__astroCompiler_M, $t7)[1]) & 0xFFFFFFFF);
$l8 = $l12 & 255;
$t8 = ($l8 === 50);
if ($t8) { break 1; }
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l20 = unpack('P', $__astroCompiler_M, $t9)[1];
do {
$t10 = ($l8 === 160);
if ($t10) { break 1; }
$t11 = (((($l12 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t11) { break 1; }
$l8 = 0;
break 3;
} while (false);
C4298::f4298(($l4 + 32) & 0xFFFFFFFF, $l1);
$l11 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l10 = ($l20 & 0xFFFFFFFF);
$l8 = 1;
break 4;
} while (false);
C4082::f4082(($l4 + 68) & 0xFFFFFFFF, $l1);
do {
do {
$t12 = $l1 + 296; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l12 = ((unpack('P', $__astroCompiler_M, $t12)[1]) & 0xFFFFFFFF);
$t13 = (($l12 & 255) === 50);
if ($t13) { break 1; }
$t14 = $l1 + 288; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l21 = unpack('P', $__astroCompiler_M, $t14)[1];
do {
$t15 = (($l12 & 255) === 160);
if ($t15) { break 1; }
$t16 = (((($l12 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t16) { break 1; }
$t17 = $l4 + 76; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l4 + 44; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l4 + 84; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l4 + 52; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 56; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 68; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l4 + 36; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l4 + 32; $t29 = 0; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$l8 = 1;
break 4;
} while (false);
$t30 = $l4 + 35; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = $l4 + 118; $t32 = ord($__astroCompiler_M[$t30]); if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l4 + 33; if ($t33 < 0 || $t33 + 2 > $__astroCompiler_N) __oob($t33);
$t34 = $l4 + 116; $t35 = (ord($__astroCompiler_M[$t33]) | (ord($__astroCompiler_M[$t33 + 1]) << 8)); if ($t34 < 0 || $t34 + 2 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255);
$t36 = $l4 + 36; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l13 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 40; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l14 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 44; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l15 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l4 + 48; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l16 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l4 + 52; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l17 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l4 + 56; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l18 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l4 + 60; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$l20 = unpack('P', $__astroCompiler_M, $t42)[1];
C4298::f4298(($l4 + 32) & 0xFFFFFFFF, $l1);
$l11 = ((__shru64($l21, 32)) & 0xFFFFFFFF);
$l10 = ($l21 & 0xFFFFFFFF);
$l6 = 0;
$l8 = 0;
break 2;
} while (false);
C4082::f4082(($l4 + 92) & 0xFFFFFFFF, $l1);
do {
do {
$t43 = $l1 + 296; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$l12 = ((unpack('P', $__astroCompiler_M, $t43)[1]) & 0xFFFFFFFF);
$l8 = ((int)((($l12 & 255) === 160))) | ((int)((((($l12 + 4294967292) & 0xFFFFFFFF) & 255) < 88)));
$t44 = $l8;
if ($t44) { break 1; }
$t45 = $l1 + 304; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l15 = ((unpack('V', $__astroCompiler_M, $t45)[1]) + $l7) & 0xFFFFFFFF;
$l16 = ($l5 - $l7) & 0xFFFFFFFF;
$t46 = C3675::f3675($l15, $l16);
$l17 = $t46;
$t47 = $l4 + 56; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l6 = 0;
$t49 = $l4 + 32; $t50 = 0; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
$t51 = $l4 + 100; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l4 + 44; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l4 + 108; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l4 + 52; $t56 = unpack('V', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l4 + 92; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l4 + 36; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$l12 = 72;
$l13 = $l7;
$l14 = $l5;
$l10 = $l7;
$l11 = $l5;
break 2;
} while (false);
$t60 = $l1 + 288; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$l20 = unpack('P', $__astroCompiler_M, $t60)[1];
$t61 = $l4 + 108; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l17 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l4 + 104; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l16 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l4 + 100; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l15 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = $l4 + 96; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l14 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l4 + 92; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l13 = unpack('V', $__astroCompiler_M, $t65)[1];
C4298::f4298(($l4 + 32) & 0xFFFFFFFF, $l1);
$l11 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l10 = ($l20 & 0xFFFFFFFF);
$l6 = 1;
} while (false);
$l18 = 4294967295;
$l9 = 0;
} while (false);
$t66 = $l1 + 552; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$t67 = ord($__astroCompiler_M[$t66]);
if ($t67) { break 4; }
break 5;
} while (false);
$l12 = 72;
$l10 = $l7;
$l11 = $l5;
break 2;
} while (false);
$l10 = $l7;
$l11 = $l5;
$l12 = $l6;
} while (false);
do {
do {
$t68 = C3601::f3601($l1, 50);
$t69 = $t68;
if ($t69) { break 1; }
$l9 = 255;
break 2;
} while (false);
$t70 = $l4 + 33; if ($t70 < 0 || $t70 + 2 > $__astroCompiler_N) __oob($t70);
$t71 = $l4 + 116; $t72 = (ord($__astroCompiler_M[$t70]) | (ord($__astroCompiler_M[$t70 + 1]) << 8)); if ($t71 < 0 || $t71 + 2 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255);
$t73 = $l4 + 35; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$t74 = $l4 + 118; $t75 = ord($__astroCompiler_M[$t73]); if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255);
$t76 = $l1 + 296; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l12 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l1 + 288; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$l21 = unpack('P', $__astroCompiler_M, $t77)[1];
$t78 = $l4 + 32; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$l9 = ord($__astroCompiler_M[$t78]);
$t79 = $l4 + 36; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l13 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l4 + 40; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l14 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l4 + 44; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l15 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l4 + 48; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l16 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l4 + 52; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l17 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l4 + 56; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l18 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l4 + 60; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$l20 = unpack('P', $__astroCompiler_M, $t85)[1];
C4298::f4298(($l4 + 32) & 0xFFFFFFFF, $l1);
$l11 = ((__shru64($l21, 32)) & 0xFFFFFFFF);
$l10 = ($l21 & 0xFFFFFFFF);
} while (false);
do {
$t86 = (($l6 & 255) === 72);
if ($t86) { break 1; }
$l6 = $l8;
break 3;
} while (false);
$l6 = $l8;
$t87 = $l1 + 552; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$t88 = (((ord($__astroCompiler_M[$t87])) & 1) === 0);
if ($t88) { break 2; }
} while (false);
$t89 = (($l19 & 65536) === 0);
if ($t89) { break 1; }
$t90 = C4019::f4019($l7, $l5);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t90);
} while (false);
$l6 = $l3 & $l6;
do {
do {
do {
do {
do {
do {
$t91 = ($l2 === 0);
if ($t91) { break 1; }
$t92 = $l6;
if ($t92) { break 2; }
break 5;
} while (false);
$t93 = $l6;
if ($t93) { break 2; }
break 3;
} while (false);
$t94 = C4309::f4309($l7, $l5);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t94);
break 3;
} while (false);
$t95 = C4310::f4310($l7, $l5);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t95);
} while (false);
do {
do {
$t96 = $l4 + 32; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$t97 = ((ord($__astroCompiler_M[$t96])) !== 2);
if ($t97) { break 1; }
C3367::f3367(($l4 + 16) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t98 = $l4 + 16; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = $l4 + 20; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = C4311::f4311(unpack('V', $__astroCompiler_M, $t98)[1], unpack('V', $__astroCompiler_M, $t99)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t100);
break 2;
} while (false);
$t101 = C4113::f4113($l12);
$t102 = ($t101 === 0);
if ($t102) { break 1; }
C3562::f3562(($l4 + 24) & 0xFFFFFFFF, $l12);
$t103 = $l4 + 24; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = $l4 + 28; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = C4114::f4114($l10, $l11, unpack('V', $__astroCompiler_M, $t103)[1], unpack('V', $__astroCompiler_M, $t104)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t105);
} while (false);
$t106 = $l1 + 548; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l1 = unpack('V', $__astroCompiler_M, $t106)[1];
do {
do {
$t107 = (($l9 & 255) === 255);
if ($t107) { break 1; }
$t108 = $l4 + 120; $t109 = $l9; if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255);
$t110 = $l4 + 116; if ($t110 < 0 || $t110 + 2 > $__astroCompiler_N) __oob($t110);
$t111 = $l4 + 121; $t112 = (ord($__astroCompiler_M[$t110]) | (ord($__astroCompiler_M[$t110 + 1]) << 8)); if ($t111 < 0 || $t111 + 2 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255);
$t113 = $l4 + 118; if ($t113 < 0 || $t113 + 1 > $__astroCompiler_N) __oob($t113);
$t114 = $l4 + 123; $t115 = ord($__astroCompiler_M[$t113]); if ($t114 < 0 || $t114 + 1 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255);
$t116 = $l4 + 148; $t117 = $l20; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
$t118 = $l4 + 144; $t119 = $l18; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l4 + 140; $t121 = $l17; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l4 + 136; $t123 = $l16; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l4 + 132; $t125 = $l15; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l4 + 128; $t127 = $l14; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l4 + 124; $t129 = $l13; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
break 2;
} while (false);
C4312::f4312(($l4 + 120) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
C3367::f3367(($l4 + 8) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t130 = $l4 + 8; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$l20 = unpack('P', $__astroCompiler_M, $t130)[1];
C6162::f6162($l4, ($l4 + 32) & 0xFFFFFFFF);
$t131 = $l4; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l6 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l4 + 4; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l12 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = C3675::f3675($l6, $l12);
$l9 = $t133;
$t134 = $l0 + 4; $t135 = $l1; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l0; $t137 = $l7; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
__copy($__astroCompiler_M, ($l0 + 8) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF, 36);
$t138 = $l0 + 76; $t139 = $l8; if ($t138 < 0 || $t138 + 1 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255);
$t140 = $l0 + 72; $t141 = 4294967295; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l0 + 64; $t143 = 4294967295; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
$t144 = $l0 + 60; $t145 = $l9; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l0 + 56; $t147 = $l12; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l0 + 52; $t149 = $l6; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l0 + 44; $t151 = $l20; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$l8 = 2;
break 2;
} while (false);
do {
do {
$t152 = (($l9 & 255) === 255);
if ($t152) { break 1; }
$t153 = $l4 + 156; $t154 = $l9; if ($t153 < 0 || $t153 + 1 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255);
$t155 = $l4 + 116; if ($t155 < 0 || $t155 + 2 > $__astroCompiler_N) __oob($t155);
$t156 = $l4 + 157; $t157 = (ord($__astroCompiler_M[$t155]) | (ord($__astroCompiler_M[$t155 + 1]) << 8)); if ($t156 < 0 || $t156 + 2 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255);
$t158 = $l4 + 118; if ($t158 < 0 || $t158 + 1 > $__astroCompiler_N) __oob($t158);
$t159 = $l4 + 159; $t160 = ord($__astroCompiler_M[$t158]); if ($t159 < 0 || $t159 + 1 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255);
$t161 = $l4 + 184; $t162 = $l20; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
__st64($__astroCompiler_M, $t161, $t162);
$t163 = $l4 + 180; $t164 = $l18; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l4 + 176; $t166 = $l17; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l4 + 172; $t168 = $l16; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l4 + 168; $t170 = $l15; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l4 + 164; $t172 = $l14; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l4 + 160; $t174 = $l13; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
break 2;
} while (false);
C4312::f4312(($l4 + 156) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
$t175 = $l1 + 548; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$l1 = unpack('V', $__astroCompiler_M, $t175)[1];
__copy($__astroCompiler_M, ($l0 + 44) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 36);
$t176 = $l0 + 4; $t177 = $l1; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$__astroCompiler_M[$t176] = chr($t177 & 255); $__astroCompiler_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroCompiler_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroCompiler_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l0; $t179 = $l7; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
__copy($__astroCompiler_M, ($l0 + 8) & 0xFFFFFFFF, ($l4 + 156) & 0xFFFFFFFF, 36);
$t180 = $l0 + 80; $t181 = 4294967295; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
} while (false);
$t182 = $l0 + 84; $t183 = $l8; if ($t182 < 0 || $t182 + 1 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255);
$__astroCompiler_G0 = ($l4 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
