<?php
namespace AstroPHP\Internal\Generated;
final class C196 {
public static function f196($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 36; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 28; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l5 + 40; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l6 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l6);
if ($t8) { break 1; }
$t9 = ($l6 < 2);
if ($t9) { break 1; }
$l6 = 255;
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 2; }
do {
do {
do {
do {
do {
$t12 = $l1 + 296; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) === 102);
if ($t13) { break 1; }
C197::f197(($l5 + 64) & 0xFFFFFFFF, $l1);
do {
$t14 = $l5 + 32; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l5 + 36; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ((unpack('V', $__astroPHP_M, $t14)[1]) !== $l6);
if ($t16) { break 1; }
$t17 = C198::f198(($l5 + 28) & 0xFFFFFFFF, $l6, 1);
$l6 = $t17 & 255;
$l7 = $l6;
$t18 = ($l6 !== 2);
if ($t18) { break 4; }
} while (false);
$t19 = $l5 + 28; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l5 + 32; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t19)[1]) + (($l7 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t21 = $l5 + 64; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l6; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l5 + 72; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l6 + 8; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l5 + 80; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l6 + 16; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l5 + 88; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l6 + 24; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l5 + 32; $t34 = ($l7 + 1) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l8 = 255;
break 2;
} while (false);
C199::f199(($l5 + 44) & 0xFFFFFFFF, $l1);
$t35 = $l5 + 48; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l6 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l5 + 44; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l7 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l5 + 52; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l8 = ord($__astroPHP_M[$t37]);
} while (false);
$l9 = $l8;
$l7 = $l7;
$l6 = $l6;
$t38 = $l1 + 296; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l10 = unpack('V', $__astroPHP_M, $t38)[1];
$l8 = $l10 & 255;
$t39 = (($l2 & 255) === $l8);
if ($t39) { break 3; }
$t40 = ($l8 < 2);
if ($t40) { break 3; }
$t41 = $l1 + 312; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = unpack('V', $__astroPHP_M, $t41)[1];
if ($t42) { break 3; }
$l10 = $l10;
$t43 = $l1 + 288; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l15 = unpack('P', $__astroPHP_M, $t43)[1];
$l11 = ($l15 & 0xFFFFFFFF);
$l12 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
$l9 = $l9;
$l13 = $l7;
$l14 = $l6;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l14;
$l13 = $l13;
$l6 = $l9;
$l8 = $l12;
$l11 = $l11;
$l10 = $l10;
$t44 = (($l10 & 255) !== 100);
if ($t44) { break 2; }
$t45 = $l1 + 292; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l1 + 548; $t47 = unpack('V', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
C151::f151(($l5 + 64) & 0xFFFFFFFF, $l1);
$t48 = $l5 + 64; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$l15 = unpack('P', $__astroPHP_M, $t48)[1];
$t49 = $l5 + 72; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l16 = unpack('P', $__astroPHP_M, $t49)[1];
$t50 = $l1 + 296; $t51 = $l16; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l1 + 288; $t53 = $l15; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
do {
$l10 = $l2 & 255;
$t54 = ($l10 !== ((($l16 & 0xFFFFFFFF)) & 255));
if ($t54) { break 1; }
do {
$t55 = (($l6 & 255) !== 255);
if ($t55) { break 1; }
$l8 = $l7;
$l7 = $l13;
$l6 = 255;
break 10;
} while (false);
$t56 = $l1 + 553; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$t57 = (ord($__astroPHP_M[$t56])) & 64;
if ($t57) { break 6; }
$t58 = C200::f200(1088839, 35, $l11, $l8);
$l10 = $t58;
do {
$t59 = $l1 + 328; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l8 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l1 + 320; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ($l8 !== (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t62 = $l1 + 324; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = (((unpack('V', $__astroPHP_M, $t62)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t64 = $l10; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l1 + 328; $t66 = ($l8 + 1) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
break 6;
} while (false);
do {
$t67 = (($l6 & 255) === 255);
if ($t67) { break 1; }
$t68 = C202::f202($l13, $l7);
C144::f144($l1, $t68);
break 6;
} while (false);
do {
do {
$t69 = $l1 + 296; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$t70 = ((ord($__astroPHP_M[$t69])) === 102);
if ($t70) { break 1; }
C197::f197(($l5 + 64) & 0xFFFFFFFF, $l1);
do {
$t71 = $l5 + 32; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l5 + 36; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l6 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = ((unpack('V', $__astroPHP_M, $t71)[1]) !== $l6);
if ($t73) { break 1; }
$t74 = C198::f198(($l5 + 28) & 0xFFFFFFFF, $l6, 1);
$l6 = $t74 & 255;
$t75 = ($l6 === 2);
if ($t75) { break 1; }
$l7 = $l6;
break 7;
} while (false);
$t76 = $l5 + 28; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = $l5 + 32; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l8 = unpack('V', $__astroPHP_M, $t77)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t76)[1]) + (($l8 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t78 = $l5 + 64; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l6; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l5 + 72; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l6 + 8; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l5 + 80; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l6 + 16; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l5 + 88; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$t88 = $l6 + 24; $t89 = unpack('P', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l5 + 32; $t91 = ($l8 + 1) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$l8 = $l7;
$l7 = $l13;
$l6 = 255;
break 2;
} while (false);
C199::f199(($l5 + 44) & 0xFFFFFFFF, $l1);
$t92 = $l5 + 48; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l8 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = $l5 + 44; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l7 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = $l5 + 52; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$l6 = ord($__astroPHP_M[$t94]);
} while (false);
$l6 = $l6;
$l7 = $l7;
$l8 = $l8;
$t95 = $l1 + 296; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l12 = unpack('V', $__astroPHP_M, $t95)[1];
$l11 = $l12 & 255;
$t96 = ($l10 === $l11);
if ($t96) { break 3; }
$t97 = ($l11 < 2);
if ($t97) { break 3; }
$l10 = $l12;
$t98 = $l1 + 288; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$l15 = unpack('P', $__astroPHP_M, $t98)[1];
$l11 = ($l15 & 0xFFFFFFFF);
$l12 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
$l9 = $l6;
$l13 = $l7;
$l14 = $l8;
$l8 = $l8;
$l7 = $l7;
$l6 = $l6;
$t99 = $l1 + 312; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = ((unpack('V', $__astroPHP_M, $t99)[1]) === 0);
if ($t100) { continue 1; }
break 8;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C154::f154(($l5 + 16) & 0xFFFFFFFF, $l2);
C154::f154(($l5 + 8) & 0xFFFFFFFF, $l10);
$t101 = $l5 + 16; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = $l5 + 20; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = $l5 + 8; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = $l5 + 12; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = C163::f163(unpack('V', $__astroPHP_M, $t101)[1], unpack('V', $__astroPHP_M, $t102)[1], 1081235, 1, unpack('V', $__astroPHP_M, $t103)[1], unpack('V', $__astroPHP_M, $t104)[1], $l11, $l8, $l3, $l4);
C144::f144($l1, $t105);
break 3;
} while (false);
$l8 = $l8;
$l7 = $l7;
$l6 = $l6;
break 5;
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l7;
$l7 = $l13;
$l6 = $l6;
break 3;
} while (false);
$l8 = $l6;
$l7 = $l7;
$l6 = $l9;
break 2;
} while (false);
$l6 = 255;
} while (false);
$t106 = $l5 + 36; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l0 + 8; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l5 + 28; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$t110 = $l0; $t111 = unpack('P', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$t112 = $l5 + 53; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
$t113 = $l0 + 25; $t114 = unpack('P', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l5 + 60; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = $l0 + 32; $t117 = unpack('V', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l0 + 24; $t119 = $l6; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255);
$t120 = $l0 + 20; $t121 = $l8; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l0 + 16; $t123 = $l7; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
