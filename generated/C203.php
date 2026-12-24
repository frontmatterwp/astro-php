<?php
namespace AstroPHP\Internal\Generated;
final class C203 {
public static function f203($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l5 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 52; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 44; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l5 + 56; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l6 = ((unpack('P', $__astroPHP_M, $t7)[1]) & 0xFFFFFFFF);
$t8 = (($l2 & 255) === ($l6 & 255));
if ($t8) { break 1; }
$t9 = (($l6 & 255) < 2);
if ($t9) { break 1; }
$l7 = 255;
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 2; }
$l6 = $l6;
$t12 = $l1 + 288; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l18 = unpack('P', $__astroPHP_M, $t12)[1];
$l8 = ($l18 & 0xFFFFFFFF);
$l9 = ((__shru64($l18, 32)) & 0xFFFFFFFF);
$l10 = 1;
$l11 = 255;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l13;
$l14 = $l14;
$l7 = $l11;
$l9 = $l9;
$l8 = $l8;
$l15 = $l6;
do {
$t13 = $l10 & 1;
if ($t13) { break 1; }
$t14 = (($l15 & 255) !== 100);
if ($t14) { break 3; }
$t15 = $l1 + 292; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 548; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C151::f151(($l5 + 80) & 0xFFFFFFFF, $l1);
$t18 = $l5 + 80; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l18 = unpack('P', $__astroPHP_M, $t18)[1];
$t19 = $l5 + 88; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l19 = unpack('P', $__astroPHP_M, $t19)[1];
$t20 = $l1 + 296; $t21 = $l19; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l1 + 288; $t23 = $l18; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = (($l2 & 255) !== ((($l19 & 0xFFFFFFFF)) & 255));
if ($t24) { break 1; }
do {
$t25 = (($l7 & 255) !== 255);
if ($t25) { break 1; }
$l12 = $l12;
$l15 = $l14;
$l7 = 255;
break 10;
} while (false);
$t26 = $l1 + 553; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = (ord($__astroPHP_M[$t26])) & 64;
if ($t27) { break 7; }
$t28 = C200::f200(1088839, 35, $l8, $l9);
$l6 = $t28;
do {
$t29 = $l1 + 328; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l15 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l1 + 320; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ($l15 !== (unpack('V', $__astroPHP_M, $t30)[1]));
if ($t31) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t32 = $l1 + 324; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = (((unpack('V', $__astroPHP_M, $t32)[1]) + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t34 = $l6; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 328; $t36 = ($l15 + 1) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 7;
} while (false);
do {
$t37 = (($l7 & 255) === 255);
if ($t37) { break 1; }
$t38 = C202::f202($l14, $l12);
C144::f144($l1, $t38);
break 7;
} while (false);
$l7 = 0;
$l15 = 255;
do {
do {
do {
do {
$t39 = $l1 + 296; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = (((((unpack('P', $__astroPHP_M, $t39)[1]) & 0xFFFFFFFF)) & 255) + 4294967196) & 0xFFFFFFFF;
if ($t40 === 0) { break 2; } elseif ($t40 === 1) { break 1; } elseif ($t40 === 2) { break 3; } else { break 1; }
} while (false);
$t41 = $l1 + 288; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$l18 = unpack('P', $__astroPHP_M, $t41)[1];
C204::f204(($l5 + 16) & 0xFFFFFFFF, $l1);
$t42 = $l5 + 20; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l15 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l5 + 16; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l6 = ord($__astroPHP_M[$t43]);
$t44 = $l1 + 553; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$l8 = ord($__astroPHP_M[$t44]);
$t45 = $l1 + 553; $t46 = $l8 | 1; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
do {
do {
$t47 = $l1 + 296; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = (((((unpack('P', $__astroPHP_M, $t47)[1]) & 0xFFFFFFFF)) & 255) === 103);
if ($t48) { break 1; }
$l7 = $l15;
$l15 = $l6;
break 2;
} while (false);
$t49 = $l1 + 288; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l1 + 548; $t51 = __shru64((unpack('P', $__astroPHP_M, $t49)[1]), 32); if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
C151::f151(($l5 + 80) & 0xFFFFFFFF, $l1);
$t52 = $l5 + 80; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$l19 = unpack('P', $__astroPHP_M, $t52)[1];
$t53 = $l5 + 88; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 296; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l1 + 288; $t57 = $l19; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
C177::f177(($l5 + 8) & 0xFFFFFFFF, $l1, 1);
$t58 = $l1 + 548; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l10 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l5 + 12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l11 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l5 + 8; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$l13 = ord($__astroPHP_M[$t60]);
do {
do {
$t61 = $l1 + 544; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l16 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l16 + 8; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l9 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l9 + 16; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l17 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = ($l17 >= 28);
if ($t64) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l17 = (($l17 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t65 = $l9; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ($l17 < (unpack('V', $__astroPHP_M, $t65)[1]));
if ($t66) { break 1; }
$t67 = $l9 + 16; $t68 = $l17; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$l7 = $l17;
} while (false);
$l9 = $l7;
$l7 = $l9;
do {
$t69 = $l9;
if ($t69) { break 1; }
$t70 = C1786::f1786($l16, 4, 28);
$l7 = $t70;
} while (false);
$l7 = $l7;
$t71 = ($l7 === 0);
if ($t71) { break 7; }
$t72 = $l7 + 24; $t73 = 4294967295; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l7 + 20; $t75 = $l11; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l7 + 16; $t77 = $l13; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
$t78 = $l7 + 12; $t79 = $l15; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l7 + 8; $t81 = $l6; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$t82 = $l7 + 4; $t83 = $l10; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l7; $t85 = ($l18 & 0xFFFFFFFF); if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$l7 = $l7;
$l15 = 3;
} while (false);
$t86 = $l1 + 553; $t87 = $l8; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
$l7 = $l7;
$l15 = $l15;
} while (false);
$l15 = $l15;
$l7 = $l7;
do {
$t88 = $l5 + 48; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l5 + 52; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l6 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = ((unpack('V', $__astroPHP_M, $t88)[1]) !== $l6);
if ($t90) { break 1; }
$t91 = C153::f153(($l5 + 44) & 0xFFFFFFFF, $l6, 1);
$l6 = $t91 & 255;
$t92 = ($l6 !== 2);
if ($t92) { break 7; }
} while (false);
$t93 = $l5 + 44; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l5 + 48; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l6 = unpack('V', $__astroPHP_M, $t94)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t93)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t95 = $l8 + 4; $t96 = $l7; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l8; $t98 = $l15; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255);
$t99 = $l5 + 48; $t100 = ($l6 + 1) & 0xFFFFFFFF; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$l12 = $l12;
$l15 = $l14;
$l7 = 255;
break 2;
} while (false);
C199::f199(($l5 + 60) & 0xFFFFFFFF, $l1);
$t101 = $l5 + 64; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l12 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = $l5 + 60; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l15 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = $l5 + 68; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$l7 = ord($__astroPHP_M[$t103]);
} while (false);
$l7 = $l7;
$l15 = $l15;
$l12 = $l12;
$t104 = $l1 + 296; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l8 = unpack('V', $__astroPHP_M, $t104)[1];
$l6 = $l8 & 255;
$t105 = (($l2 & 255) === $l6);
if ($t105) { break 5; }
$t106 = ($l6 < 2);
if ($t106) { break 5; }
$l6 = $l8;
$t107 = $l1 + 288; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
$l18 = unpack('P', $__astroPHP_M, $t107)[1];
$l8 = ($l18 & 0xFFFFFFFF);
$l9 = ((__shru64($l18, 32)) & 0xFFFFFFFF);
$l10 = 0;
$l11 = $l7;
$l14 = $l15;
$l13 = $l12;
$l12 = $l12;
$l15 = $l15;
$l7 = $l7;
$t108 = $l1 + 312; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = ((unpack('V', $__astroPHP_M, $t108)[1]) === 0);
if ($t109) { continue 1; }
break 8;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C154::f154(($l5 + 32) & 0xFFFFFFFF, $l2);
C154::f154(($l5 + 24) & 0xFFFFFFFF, $l15);
$t110 = $l5 + 32; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = $l5 + 36; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = $l5 + 24; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l5 + 28; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = C163::f163(unpack('V', $__astroPHP_M, $t110)[1], unpack('V', $__astroPHP_M, $t111)[1], 1081235, 1, unpack('V', $__astroPHP_M, $t112)[1], unpack('V', $__astroPHP_M, $t113)[1], $l8, $l9, $l3, $l4);
C144::f144($l1, $t114);
break 4;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l12;
$l15 = $l15;
$l7 = $l7;
break 3;
} while (false);
$l12 = $l12;
$l15 = $l14;
$l7 = $l7;
break 2;
} while (false);
$l7 = 255;
} while (false);
$t115 = $l5 + 52; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$t116 = $l0 + 8; $t117 = unpack('P', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = $l5 + 44; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$t119 = $l0; $t120 = unpack('P', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$t121 = $l5 + 69; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
$t122 = $l0 + 25; $t123 = unpack('P', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = $l5 + 76; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = $l0 + 32; $t126 = unpack('V', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l0 + 24; $t128 = $l7; if ($t127 < 0 || $t127 + 1 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255);
$t129 = $l0 + 20; $t130 = $l12; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l0 + 16; $t132 = $l15; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
