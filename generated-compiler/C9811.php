<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9811 {
public static function f9811($l0, $l1, $l2, $l3, $l4) {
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l5 = ($__astroCompiler_G0 - 448) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 108; $t1 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = ($l4 > 500);
if ($t2) { break 1; }
$l6 = ((($l5 + 400) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l7 = ((($l5 + 360) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l8 = ((($l5 + 316) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l9 = ((($l5 + 168) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l10 = ((($l5 + 228) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l11 = ((($l5 + 272) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l12 = ((($l5 + 400) & 0xFFFFFFFF) + 5) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = $l1 + 5; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l13 = ord($__astroCompiler_M[$t3]);
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l14 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l15 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l16 = unpack('V', $__astroCompiler_M, $t7)[1];
C11462::f11462(($l5 + 112) & 0xFFFFFFFF, $l1);
do {
$t8 = $l5 + 112; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 4294967295);
if ($t9) { break 1; }
C7422::f7422(($l5 + 112) & 0xFFFFFFFF);
$t10 = $l0; $t11 = 4294967294; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
break 4;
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
$t12 = $l5 + 116; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l17 = unpack('V', $__astroCompiler_M, $t13)[1];
$l18 = (($l17 > 1)) ? (($l17 + 4294967294) & 0xFFFFFFFF) : 9;
$t14 = $l18;
if ($t14 === 0) { break 2; } elseif ($t14 === 1) { break 3; } elseif ($t14 === 2) { break 6; } elseif ($t14 === 3) { break 6; } elseif ($t14 === 4) { break 3; } elseif ($t14 === 5) { break 7; } elseif ($t14 === 6) { break 3; } elseif ($t14 === 7) { break 3; } elseif ($t14 === 8) { break 3; } elseif ($t14 === 9) { break 8; } else { break 1; }
} while (false);
$t15 = ($l18 + 4294967274) & 0xFFFFFFFF;
if ($t15 === 0) { break 3; } elseif ($t15 === 1) { break 8; } elseif ($t15 === 2) { break 8; } elseif ($t15 === 3) { break 8; } else { break 2; }
} while (false);
$l17 = ($l4 + 4) & 0xFFFFFFFF;
C244::f244(($l5 + 16) & 0xFFFFFFFF, $l17);
$t16 = $l5 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l5 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = C3358::f3358(unpack('V', $__astroCompiler_M, $t16)[1], unpack('V', $__astroCompiler_M, $t17)[1], 1204977, 2);
$t19 = $t18;
if ($t19) { break 3; }
$t20 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l17 = unpack('V', $__astroCompiler_M, $t20)[1];
} while (false);
$t21 = ($l17 > 27);
if ($t21) { break 7; }
C10517::f10517($l6, $l4);
$t22 = $l5 + 400; $t23 = 6; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
break 22;
} while (false);
C9199::f9199(($l5 + 96) & 0xFFFFFFFF, ($l4 + 4) & 0xFFFFFFFF);
$t24 = $l5 + 100; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l18 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l5 + 148; $t26 = $l18; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 96; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l17 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l5 + 144; $t29 = $l17; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l4 = $l17;
$l19 = $l18;
do {
$l20 = (int)(($l18 !== 4294967295));
$t30 = $l20;
if ($t30) { break 1; }
$t31 = $l17 + 8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l19 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l17 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l4 = unpack('V', $__astroCompiler_M, $t32)[1];
} while (false);
C7513::f7513(($l5 + 88) & 0xFFFFFFFF, ($l5 + 360) & 0xFFFFFFFF, 10, $l4, $l19);
$t33 = $l5 + 88; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l4 = unpack('V', $__astroCompiler_M, $t33)[1];
$l19 = ($l4) ? $l4 : 1198568;
$t34 = $l5 + 92; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = ($l4) ? (unpack('V', $__astroCompiler_M, $t34)[1]) : 1;
$t35 = C716::f716($l19, $l4, 1215396, 3);
$t36 = $t35;
if ($t36) { break 11; }
$t37 = C716::f716($l19, $l4, 1215804, 4);
$t38 = $t37;
if ($t38) { break 11; }
$t39 = C716::f716($l19, $l4, 1215399, 3);
$t40 = $t39;
if ($t40) { break 11; }
$t41 = C716::f716($l19, $l4, 1215808, 4);
$t42 = $t41;
if ($t42) { break 11; }
$t43 = C716::f716($l19, $l4, 1215812, 3);
$t44 = $t43;
if ($t44) { break 11; }
$t45 = C716::f716($l19, $l4, 1207799, 3);
$t46 = $t45;
if ($t46) { break 11; }
$t47 = C716::f716($l19, $l4, 1207802, 3);
$t48 = $t47;
if ($t48) { break 11; }
$t49 = C716::f716($l19, $l4, 1207805, 5);
$t50 = $t49;
if ($t50) { break 11; }
$t51 = C716::f716($l19, $l4, 1207810, 5);
$t52 = $t51;
if ($t52) { break 11; }
$t53 = C716::f716($l19, $l4, 1199085, 5);
$t54 = $t53;
if ($t54) { break 11; }
$t55 = C716::f716($l19, $l4, 1215815, 9);
$t56 = $t55;
if ($t56) { break 11; }
$t57 = C716::f716($l19, $l4, 1215402, 10);
$t58 = $t57;
if ($t58) { break 11; }
$t59 = C716::f716($l19, $l4, 1206323, 5);
$t60 = $t59;
if ($t60) { break 11; }
break 12;
} while (false);
C9199::f9199(($l5 + 8) & 0xFFFFFFFF, $l17);
$t61 = $l5 + 400; $t62 = 17; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l5 + 8; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l5 + 404; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
break 20;
} while (false);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
C244::f244(($l5 + 32) & 0xFFFFFFFF, $l4);
$t66 = $l5 + 32; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l5 + 36; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
C10758::f10758(($l5 + 360) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t66)[1], unpack('V', $__astroCompiler_M, $t67)[1]);
do {
$t68 = $l5 + 360; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = ((unpack('V', $__astroCompiler_M, $t68)[1]) !== 1);
if ($t69) { break 1; }
C9199::f9199(($l5 + 24) & 0xFFFFFFFF, $l4);
$t70 = $l5 + 400; $t71 = 17179869190; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l5 + 24; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l5 + 408; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
break 20;
} while (false);
$t75 = $l5 + 364; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$t76 = $l5 + 365; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$t77 = $l5 + 366; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = $l5 + 368; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = C10409::f10409(ord($__astroCompiler_M[$t75]), ord($__astroCompiler_M[$t76]), ord($__astroCompiler_M[$t77]), unpack('g', $__astroCompiler_M, $t78)[1]);
$t80 = $l5 + 405; $t81 = $t79; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l5 + 404; $t83 = 1; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255);
$t84 = $l5 + 400; $t85 = 7; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
break 19;
} while (false);
$t86 = $l1 + 5; $t87 = $l13; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255);
$t88 = $l1; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l4 = unpack('V', $__astroCompiler_M, $t88)[1];
$t89 = $l4 + 28; $t90 = $l14; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l4 + 24; $t92 = $l15; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l4 + 20; $t94 = $l16; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
C9084::f9084(($l5 + 360) & 0xFFFFFFFF, $l1);
$t95 = $l7; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l5 + 168; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l7 + 8; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l5 + 176; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l5 + 360; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l4 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = ($l4 === 4294967294);
if ($t102) { break 4; }
$t103 = $l5 + 388; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 28; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l5 + 380; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 20; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l5 + 176; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 12; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l5 + 168; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 4; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l0; $t116 = $l4; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
break 17;
} while (false);
C10759::f10759(($l5 + 64) & 0xFFFFFFFF, $l4);
do {
$t117 = $l5 + 64; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l17 = unpack('V', $__astroCompiler_M, $t117)[1];
$t118 = ($l17 === 4294967295);
if ($t118) { break 1; }
$t119 = $l5 + 68; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l25 = unpack('g', $__astroCompiler_M, $t119)[1];
$t120 = $l5 + 320; $t121 = $l17; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l5 + 324; $t123 = $l25; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
__stb($__astroCompiler_M, $t122, pack('g', $t123));
$l4 = 13;
break 7;
} while (false);
C10760::f10760(($l5 + 56) & 0xFFFFFFFF, $l4);
do {
$t124 = $l5 + 56; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l17 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = ($l17 === 4294967295);
if ($t125) { break 1; }
$t126 = $l5 + 60; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l25 = unpack('g', $__astroCompiler_M, $t126)[1];
$t127 = $l5 + 320; $t128 = $l17; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l5 + 324; $t130 = $l25; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
__stb($__astroCompiler_M, $t129, pack('g', $t130));
$l4 = 14;
break 7;
} while (false);
C10761::f10761(($l5 + 48) & 0xFFFFFFFF, $l4);
do {
$t131 = $l5 + 48; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l17 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = ($l17 === 2);
if ($t132) { break 1; }
$t133 = $l5 + 52; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l25 = unpack('g', $__astroCompiler_M, $t133)[1];
$t134 = $l5 + 320; $t135 = $l17; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l5 + 324; $t137 = $l25; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
__stb($__astroCompiler_M, $t136, pack('g', $t137));
$l4 = 15;
break 7;
} while (false);
C10762::f10762(($l5 + 40) & 0xFFFFFFFF, $l4);
$t138 = $l5 + 40; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l17 = unpack('V', $__astroCompiler_M, $t138)[1];
$t139 = ($l17 === 4294967295);
if ($t139) { break 5; }
$t140 = $l5 + 44; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l25 = unpack('g', $__astroCompiler_M, $t140)[1];
$t141 = $l5 + 320; $t142 = $l17; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l5 + 324; $t144 = $l25; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
__stb($__astroCompiler_M, $t143, pack('g', $t144));
$l4 = 16;
break 6;
} while (false);
C10517::f10517($l6, $l4);
$t145 = $l5 + 400; $t146 = 6; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
$t147 = $l4; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$l4 = unpack('V', $__astroCompiler_M, $t147)[1];
$l4 = (($l4 > 1)) ? (($l4 + 4294967271) & 0xFFFFFFFF) : 4294967282;
$t148 = ($l4 >= 3);
if ($t148) { break 3; }
$t149 = $l5 + 360; $t150 = ($l4 + 30) & 0xFFFFFFFF; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l5 + 172; $t152 = $l3; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l5 + 168; $t154 = $l2; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l5 + 176; $t156 = ($l5 + 108) & 0xFFFFFFFF; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
C9810::f9810(($l5 + 400) & 0xFFFFFFFF, $l1, ($l5 + 168) & 0xFFFFFFFF);
do {
$t157 = $l5 + 400; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$l4 = unpack('V', $__astroCompiler_M, $t157)[1];
$t158 = ($l4 === 4294967294);
if ($t158) { break 1; }
$t159 = $l5 + 428; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 28; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l5 + 420; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 20; $t164 = unpack('P', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
__st64($__astroCompiler_M, $t163, $t164);
$t165 = $l5 + 412; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
$t166 = $l0 + 12; $t167 = unpack('P', $__astroCompiler_M, $t165)[1]; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
__st64($__astroCompiler_M, $t166, $t167);
$t168 = $l5 + 404; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
$t169 = $l0 + 4; $t170 = unpack('P', $__astroCompiler_M, $t168)[1]; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
__st64($__astroCompiler_M, $t169, $t170);
$t171 = $l0; $t172 = $l4; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
C9616::f9616(($l5 + 360) & 0xFFFFFFFF);
break 16;
} while (false);
$t173 = $l5 + 376; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
$t174 = $l6 + 16; $t175 = unpack('P', $__astroCompiler_M, $t173)[1]; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
__st64($__astroCompiler_M, $t174, $t175);
$t176 = $l5 + 368; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l6 + 8; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
$t179 = $l5 + 360; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$t180 = $l6; $t181 = unpack('P', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
__st64($__astroCompiler_M, $t180, $t181);
$t182 = $l5 + 400; $t183 = 6; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255); $__astroCompiler_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroCompiler_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroCompiler_M[$t182 + 3] = chr(($t183 >> 24) & 255);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
break 16;
} while (false);
C7582::f7582(($l0 + 4) & 0xFFFFFFFF, $l4);
$t184 = $l0 + 32; $t185 = ((($l16 - $l15) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$__astroCompiler_M[$t184] = chr($t185 & 255); $__astroCompiler_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroCompiler_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroCompiler_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l0 + 28; $t187 = $l14; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l0; $t189 = 4294967295; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255); $__astroCompiler_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroCompiler_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroCompiler_M[$t188 + 3] = chr(($t189 >> 24) & 255);
break 14;
} while (false);
$t190 = $l5 + 176; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
$t191 = $l6 + 8; $t192 = unpack('P', $__astroCompiler_M, $t190)[1]; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
__st64($__astroCompiler_M, $t191, $t192);
$t193 = $l5 + 168; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
$t194 = $l6; $t195 = unpack('P', $__astroCompiler_M, $t193)[1]; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
__st64($__astroCompiler_M, $t194, $t195);
$t196 = $l5 + 400; $t197 = 9; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
break 14;
} while (false);
C11753::f11753(1204335, 40, 1214764);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C10517::f10517($l8, $l4);
$l4 = 6;
} while (false);
$t198 = $l5 + 316; $t199 = $l4; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255); $__astroCompiler_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroCompiler_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroCompiler_M[$t198 + 3] = chr(($t199 >> 24) & 255);
C10757::f10757($l2, ($l5 + 316) & 0xFFFFFFFF);
break 11;
} while (false);
$t200 = $l1 + 5; if ($t200 < 0 || $t200 + 1 > $__astroCompiler_N) __oob($t200);
$l19 = ord($__astroCompiler_M[$t200]);
$t201 = $l1; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$l4 = unpack('V', $__astroCompiler_M, $t201)[1];
$t202 = $l4 + 28; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$l21 = unpack('V', $__astroCompiler_M, $t202)[1];
$t203 = $l4 + 28; $t204 = $l14; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255); $__astroCompiler_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroCompiler_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroCompiler_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l4 + 24; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$l22 = unpack('V', $__astroCompiler_M, $t205)[1];
$t206 = $l4 + 24; $t207 = $l15; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l4 + 20; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$l23 = unpack('V', $__astroCompiler_M, $t208)[1];
$t209 = $l4 + 20; $t210 = $l16; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$__astroCompiler_M[$t209] = chr($t210 & 255); $__astroCompiler_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroCompiler_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroCompiler_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$t211 = $l1 + 5; $t212 = $l13; if ($t211 < 0 || $t211 + 1 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255);
C7437::f7437(($l5 + 400) & 0xFFFFFFFF, $l1);
do {
$t213 = $l5 + 400; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$t214 = ((unpack('V', $__astroCompiler_M, $t213)[1]) === 4294967294);
if ($t214) { break 1; }
C7439::f7439(($l5 + 400) & 0xFFFFFFFF);
$t215 = $l1 + 5; $t216 = $l19; if ($t215 < 0 || $t215 + 1 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255);
$t217 = $l1; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$l4 = unpack('V', $__astroCompiler_M, $t217)[1];
$t218 = $l4 + 28; $t219 = $l21; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l4 + 24; $t221 = $l22; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$__astroCompiler_M[$t220] = chr($t221 & 255); $__astroCompiler_M[$t220 + 1] = chr(($t221 >> 8) & 255); $__astroCompiler_M[$t220 + 2] = chr(($t221 >> 16) & 255); $__astroCompiler_M[$t220 + 3] = chr(($t221 >> 24) & 255);
$t222 = $l4 + 20; $t223 = $l23; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$__astroCompiler_M[$t222] = chr($t223 & 255); $__astroCompiler_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroCompiler_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroCompiler_M[$t222 + 3] = chr(($t223 >> 24) & 255);
break 2;
} while (false);
$t224 = $l12; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
$t225 = $l5 + 152; $t226 = unpack('P', $__astroCompiler_M, $t224)[1]; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
__st64($__astroCompiler_M, $t225, $t226);
$t227 = $l12 + 7; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$t228 = $l5 + 159; $t229 = unpack('V', $__astroCompiler_M, $t227)[1]; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$__astroCompiler_M[$t228] = chr($t229 & 255); $__astroCompiler_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroCompiler_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroCompiler_M[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l5 + 404; if ($t230 < 0 || $t230 + 1 > $__astroCompiler_N) __oob($t230);
$l4 = ord($__astroCompiler_M[$t230]);
$t231 = ($l4 !== 255);
if ($t231) { break 2; }
} while (false);
$t232 = $l1 + 5; if ($t232 < 0 || $t232 + 1 > $__astroCompiler_N) __oob($t232);
$l21 = ord($__astroCompiler_M[$t232]);
$t233 = $l1; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$l4 = unpack('V', $__astroCompiler_M, $t233)[1];
$t234 = $l4 + 28; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$l22 = unpack('V', $__astroCompiler_M, $t234)[1];
$t235 = $l4 + 24; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$l23 = unpack('V', $__astroCompiler_M, $t235)[1];
$t236 = $l4 + 20; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$l24 = unpack('V', $__astroCompiler_M, $t236)[1];
$t237 = $l5 + 400; $t238 = 0; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$__astroCompiler_M[$t237] = chr($t238 & 255); $__astroCompiler_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroCompiler_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroCompiler_M[$t237 + 3] = chr(($t238 >> 24) & 255);
$t239 = $l5 + 444; $t240 = 0; if ($t239 < 0 || $t239 + 1 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255);
$l4 = $l17;
$l19 = $l18;
do {
$t241 = $l20;
if ($t241) { break 1; }
$t242 = $l17 + 8; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$l19 = unpack('V', $__astroCompiler_M, $t242)[1];
$t243 = $l17 + 4; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$l4 = unpack('V', $__astroCompiler_M, $t243)[1];
} while (false);
C7513::f7513(($l5 + 80) & 0xFFFFFFFF, ($l5 + 208) & 0xFFFFFFFF, 10, $l4, $l19);
$t244 = $l5 + 80; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$l4 = unpack('V', $__astroCompiler_M, $t244)[1];
$l19 = ($l4) ? $l4 : 1198568;
$t245 = $l5 + 84; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$l4 = ($l4) ? (unpack('V', $__astroCompiler_M, $t245)[1]) : 1;
$t246 = C716::f716($l19, $l4, 1215396, 3);
$t247 = $t246;
if ($t247) { break 2; }
$t248 = C716::f716($l19, $l4, 1215399, 3);
$t249 = $t248;
if ($t249) { break 3; }
do {
$t250 = C716::f716($l19, $l4, 1215402, 10);
$t251 = $t250;
if ($t251) { break 1; }
C7511::f7511(($l5 + 72) & 0xFFFFFFFF, $l1);
$t252 = $l5 + 360; $t253 = 33; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$__astroCompiler_M[$t252] = chr($t253 & 255); $__astroCompiler_M[$t252 + 1] = chr(($t253 >> 8) & 255); $__astroCompiler_M[$t252 + 2] = chr(($t253 >> 16) & 255); $__astroCompiler_M[$t252 + 3] = chr(($t253 >> 24) & 255);
$t254 = $l5 + 72; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
$t255 = $l5 + 388; $t256 = unpack('P', $__astroCompiler_M, $t254)[1]; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
__st64($__astroCompiler_M, $t255, $t256);
break 6;
} while (false);
C9822::f9822(($l5 + 360) & 0xFFFFFFFF, $l1, $l3);
break 4;
} while (false);
$t257 = $l5 + 159; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$t258 = $l12 + 7; $t259 = unpack('V', $__astroCompiler_M, $t257)[1]; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$__astroCompiler_M[$t258] = chr($t259 & 255); $__astroCompiler_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroCompiler_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroCompiler_M[$t258 + 3] = chr(($t259 >> 24) & 255);
$t260 = $l5 + 152; if ($t260 < 0 || $t260 + 8 > $__astroCompiler_N) __oob($t260);
$t261 = $l12; $t262 = unpack('P', $__astroCompiler_M, $t260)[1]; if ($t261 < 0 || $t261 + 8 > $__astroCompiler_N) __oob($t261);
__st64($__astroCompiler_M, $t261, $t262);
$t263 = $l5 + 404; $t264 = $l4; if ($t263 < 0 || $t263 + 1 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255);
$t265 = $l5 + 400; $t266 = 7; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255); $__astroCompiler_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroCompiler_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroCompiler_M[$t265 + 3] = chr(($t266 >> 24) & 255);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
break 6;
} while (false);
C9821::f9821(($l5 + 360) & 0xFFFFFFFF, $l1, ($l5 + 400) & 0xFFFFFFFF, $l3);
break 2;
} while (false);
C9824::f9824(($l5 + 360) & 0xFFFFFFFF, $l1, ($l5 + 400) & 0xFFFFFFFF, $l3);
} while (false);
$t267 = $l5 + 360; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$t268 = ((unpack('V', $__astroCompiler_M, $t267)[1]) === 4294967294);
if ($t268) { break 2; }
} while (false);
$t269 = $l1 + 5; $t270 = $l21; if ($t269 < 0 || $t269 + 1 > $__astroCompiler_N) __oob($t269);
$__astroCompiler_M[$t269] = chr($t270 & 255);
$t271 = $l1; if ($t271 < 0 || $t271 + 4 > $__astroCompiler_N) __oob($t271);
$l4 = unpack('V', $__astroCompiler_M, $t271)[1];
$t272 = $l4 + 28; $t273 = $l22; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
$__astroCompiler_M[$t272] = chr($t273 & 255); $__astroCompiler_M[$t272 + 1] = chr(($t273 >> 8) & 255); $__astroCompiler_M[$t272 + 2] = chr(($t273 >> 16) & 255); $__astroCompiler_M[$t272 + 3] = chr(($t273 >> 24) & 255);
$t274 = $l4 + 24; $t275 = $l23; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroCompiler_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroCompiler_M[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = $l4 + 20; $t277 = $l24; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$__astroCompiler_M[$t276] = chr($t277 & 255); $__astroCompiler_M[$t276 + 1] = chr(($t277 >> 8) & 255); $__astroCompiler_M[$t276 + 2] = chr(($t277 >> 16) & 255); $__astroCompiler_M[$t276 + 3] = chr(($t277 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l5 + 168) & 0xFFFFFFFF, ($l5 + 360) & 0xFFFFFFFF, 36);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t278 = $l5 + 168; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$t279 = ((unpack('V', $__astroCompiler_M, $t278)[1]) === 4294967294);
if ($t279) { break 1; }
$t280 = C10763::f10763(($l5 + 144) & 0xFFFFFFFF, 1214732);
$t281 = $t280;
if ($t281) { break 6; }
$t282 = C10763::f10763(($l5 + 144) & 0xFFFFFFFF, 1214744);
$t283 = $t282;
if ($t283) { break 4; }
$t284 = C10763::f10763(($l5 + 144) & 0xFFFFFFFF, 1214756);
$t285 = $t284;
if ($t285) { break 3; }
C9809::f9809(($l5 + 400) & 0xFFFFFFFF, $l1, $l3, ($l5 + 108) & 0xFFFFFFFF);
$t286 = $l6; if ($t286 < 0 || $t286 + 8 > $__astroCompiler_N) __oob($t286);
$t287 = $l5 + 360; $t288 = unpack('P', $__astroCompiler_M, $t286)[1]; if ($t287 < 0 || $t287 + 8 > $__astroCompiler_N) __oob($t287);
__st64($__astroCompiler_M, $t287, $t288);
$t289 = $l6 + 8; if ($t289 < 0 || $t289 + 4 > $__astroCompiler_N) __oob($t289);
$t290 = $l5 + 368; $t291 = unpack('V', $__astroCompiler_M, $t289)[1]; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$__astroCompiler_M[$t290] = chr($t291 & 255); $__astroCompiler_M[$t290 + 1] = chr(($t291 >> 8) & 255); $__astroCompiler_M[$t290 + 2] = chr(($t291 >> 16) & 255); $__astroCompiler_M[$t290 + 3] = chr(($t291 >> 24) & 255);
$t292 = $l5 + 400; if ($t292 < 0 || $t292 + 4 > $__astroCompiler_N) __oob($t292);
$l4 = unpack('V', $__astroCompiler_M, $t292)[1];
$t293 = ($l4 === 4294967294);
if ($t293) { break 2; }
$t294 = $l5 + 432; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$t295 = $l0 + 32; $t296 = unpack('V', $__astroCompiler_M, $t294)[1]; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$__astroCompiler_M[$t295] = chr($t296 & 255); $__astroCompiler_M[$t295 + 1] = chr(($t296 >> 8) & 255); $__astroCompiler_M[$t295 + 2] = chr(($t296 >> 16) & 255); $__astroCompiler_M[$t295 + 3] = chr(($t296 >> 24) & 255);
$t297 = $l5 + 424; if ($t297 < 0 || $t297 + 8 > $__astroCompiler_N) __oob($t297);
$t298 = $l0 + 24; $t299 = unpack('P', $__astroCompiler_M, $t297)[1]; if ($t298 < 0 || $t298 + 8 > $__astroCompiler_N) __oob($t298);
__st64($__astroCompiler_M, $t298, $t299);
$t300 = $l5 + 416; if ($t300 < 0 || $t300 + 8 > $__astroCompiler_N) __oob($t300);
$t301 = $l0 + 16; $t302 = unpack('P', $__astroCompiler_M, $t300)[1]; if ($t301 < 0 || $t301 + 8 > $__astroCompiler_N) __oob($t301);
__st64($__astroCompiler_M, $t301, $t302);
$t303 = $l5 + 368; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$t304 = $l0 + 12; $t305 = unpack('V', $__astroCompiler_M, $t303)[1]; if ($t304 < 0 || $t304 + 4 > $__astroCompiler_N) __oob($t304);
$__astroCompiler_M[$t304] = chr($t305 & 255); $__astroCompiler_M[$t304 + 1] = chr(($t305 >> 8) & 255); $__astroCompiler_M[$t304 + 2] = chr(($t305 >> 16) & 255); $__astroCompiler_M[$t304 + 3] = chr(($t305 >> 24) & 255);
$t306 = $l5 + 360; if ($t306 < 0 || $t306 + 8 > $__astroCompiler_N) __oob($t306);
$t307 = $l0 + 4; $t308 = unpack('P', $__astroCompiler_M, $t306)[1]; if ($t307 < 0 || $t307 + 8 > $__astroCompiler_N) __oob($t307);
__st64($__astroCompiler_M, $t307, $t308);
$t309 = $l0; $t310 = $l4; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
$__astroCompiler_M[$t309] = chr($t310 & 255); $__astroCompiler_M[$t309 + 1] = chr(($t310 >> 8) & 255); $__astroCompiler_M[$t309 + 2] = chr(($t310 >> 16) & 255); $__astroCompiler_M[$t309 + 3] = chr(($t310 >> 24) & 255);
break 8;
} while (false);
$t311 = $l9 + 24; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
$t312 = $l6 + 24; $t313 = unpack('V', $__astroCompiler_M, $t311)[1]; if ($t312 < 0 || $t312 + 4 > $__astroCompiler_N) __oob($t312);
$__astroCompiler_M[$t312] = chr($t313 & 255); $__astroCompiler_M[$t312 + 1] = chr(($t313 >> 8) & 255); $__astroCompiler_M[$t312 + 2] = chr(($t313 >> 16) & 255); $__astroCompiler_M[$t312 + 3] = chr(($t313 >> 24) & 255);
$t314 = $l9 + 16; if ($t314 < 0 || $t314 + 8 > $__astroCompiler_N) __oob($t314);
$t315 = $l6 + 16; $t316 = unpack('P', $__astroCompiler_M, $t314)[1]; if ($t315 < 0 || $t315 + 8 > $__astroCompiler_N) __oob($t315);
__st64($__astroCompiler_M, $t315, $t316);
$t317 = $l9 + 8; if ($t317 < 0 || $t317 + 8 > $__astroCompiler_N) __oob($t317);
$t318 = $l6 + 8; $t319 = unpack('P', $__astroCompiler_M, $t317)[1]; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
__st64($__astroCompiler_M, $t318, $t319);
$t320 = $l9; if ($t320 < 0 || $t320 + 8 > $__astroCompiler_N) __oob($t320);
$t321 = $l6; $t322 = unpack('P', $__astroCompiler_M, $t320)[1]; if ($t321 < 0 || $t321 + 8 > $__astroCompiler_N) __oob($t321);
__st64($__astroCompiler_M, $t321, $t322);
$t323 = $l5 + 400; $t324 = 8; if ($t323 < 0 || $t323 + 4 > $__astroCompiler_N) __oob($t323);
$__astroCompiler_M[$t323] = chr($t324 & 255); $__astroCompiler_M[$t323 + 1] = chr(($t324 >> 8) & 255); $__astroCompiler_M[$t323 + 2] = chr(($t324 >> 16) & 255); $__astroCompiler_M[$t323 + 3] = chr(($t324 >> 24) & 255);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
break 8;
} while (false);
$t325 = $l5 + 368; if ($t325 < 0 || $t325 + 4 > $__astroCompiler_N) __oob($t325);
$t326 = $l6 + 8; $t327 = unpack('V', $__astroCompiler_M, $t325)[1]; if ($t326 < 0 || $t326 + 4 > $__astroCompiler_N) __oob($t326);
$__astroCompiler_M[$t326] = chr($t327 & 255); $__astroCompiler_M[$t326 + 1] = chr(($t327 >> 8) & 255); $__astroCompiler_M[$t326 + 2] = chr(($t327 >> 16) & 255); $__astroCompiler_M[$t326 + 3] = chr(($t327 >> 24) & 255);
$t328 = $l5 + 360; if ($t328 < 0 || $t328 + 8 > $__astroCompiler_N) __oob($t328);
$t329 = $l6; $t330 = unpack('P', $__astroCompiler_M, $t328)[1]; if ($t329 < 0 || $t329 + 8 > $__astroCompiler_N) __oob($t329);
__st64($__astroCompiler_M, $t329, $t330);
$t331 = $l5 + 420; $t332 = $l18; if ($t331 < 0 || $t331 + 4 > $__astroCompiler_N) __oob($t331);
$__astroCompiler_M[$t331] = chr($t332 & 255); $__astroCompiler_M[$t331 + 1] = chr(($t332 >> 8) & 255); $__astroCompiler_M[$t331 + 2] = chr(($t332 >> 16) & 255); $__astroCompiler_M[$t331 + 3] = chr(($t332 >> 24) & 255);
$t333 = $l5 + 416; $t334 = $l17; if ($t333 < 0 || $t333 + 4 > $__astroCompiler_N) __oob($t333);
$__astroCompiler_M[$t333] = chr($t334 & 255); $__astroCompiler_M[$t333 + 1] = chr(($t334 >> 8) & 255); $__astroCompiler_M[$t333 + 2] = chr(($t334 >> 16) & 255); $__astroCompiler_M[$t333 + 3] = chr(($t334 >> 24) & 255);
$t335 = $l5 + 400; $t336 = 12; if ($t335 < 0 || $t335 + 4 > $__astroCompiler_N) __oob($t335);
$__astroCompiler_M[$t335] = chr($t336 & 255); $__astroCompiler_M[$t335 + 1] = chr(($t336 >> 8) & 255); $__astroCompiler_M[$t335 + 2] = chr(($t336 >> 16) & 255); $__astroCompiler_M[$t335 + 3] = chr(($t336 >> 24) & 255);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
$t337 = $l5 + 168; if ($t337 < 0 || $t337 + 4 > $__astroCompiler_N) __oob($t337);
$t338 = ((unpack('V', $__astroCompiler_M, $t337)[1]) === 4294967294);
if ($t338) { break 10; }
C9448::f9448(($l5 + 168) & 0xFFFFFFFF);
break 10;
} while (false);
C9807::f9807(($l5 + 400) & 0xFFFFFFFF, $l1, $l3, ($l5 + 108) & 0xFFFFFFFF);
$t339 = $l5 + 400; if ($t339 < 0 || $t339 + 4 > $__astroCompiler_N) __oob($t339);
$l4 = unpack('V', $__astroCompiler_M, $t339)[1];
__copy($__astroCompiler_M, ($l5 + 360) & 0xFFFFFFFF, $l6, 36);
$t340 = ($l4 === 4294967294);
if ($t340) { break 2; }
$t341 = $l5 + 272; $t342 = $l4; if ($t341 < 0 || $t341 + 4 > $__astroCompiler_N) __oob($t341);
$__astroCompiler_M[$t341] = chr($t342 & 255); $__astroCompiler_M[$t341 + 1] = chr(($t342 >> 8) & 255); $__astroCompiler_M[$t341 + 2] = chr(($t342 >> 16) & 255); $__astroCompiler_M[$t341 + 3] = chr(($t342 >> 24) & 255);
$t343 = $l5 + 440; if ($t343 < 0 || $t343 + 4 > $__astroCompiler_N) __oob($t343);
$l4 = unpack('V', $__astroCompiler_M, $t343)[1];
__copy($__astroCompiler_M, $l11, ($l5 + 360) & 0xFFFFFFFF, 36);
$t344 = $l5 + 312; $t345 = $l4; if ($t344 < 0 || $t344 + 4 > $__astroCompiler_N) __oob($t344);
$__astroCompiler_M[$t344] = chr($t345 & 255); $__astroCompiler_M[$t344 + 1] = chr(($t345 >> 8) & 255); $__astroCompiler_M[$t344 + 2] = chr(($t345 >> 16) & 255); $__astroCompiler_M[$t344 + 3] = chr(($t345 >> 24) & 255);
C10757::f10757($l2, ($l5 + 272) & 0xFFFFFFFF);
break 6;
} while (false);
C9812::f9812(($l5 + 400) & 0xFFFFFFFF, $l1, $l3, ($l5 + 108) & 0xFFFFFFFF);
$t346 = $l5 + 400; if ($t346 < 0 || $t346 + 4 > $__astroCompiler_N) __oob($t346);
$l4 = unpack('V', $__astroCompiler_M, $t346)[1];
__copy($__astroCompiler_M, ($l5 + 360) & 0xFFFFFFFF, $l6, 36);
$t347 = ($l4 === 4294967294);
if ($t347) { break 3; }
$t348 = $l5 + 228; $t349 = $l4; if ($t348 < 0 || $t348 + 4 > $__astroCompiler_N) __oob($t348);
$__astroCompiler_M[$t348] = chr($t349 & 255); $__astroCompiler_M[$t348 + 1] = chr(($t349 >> 8) & 255); $__astroCompiler_M[$t348 + 2] = chr(($t349 >> 16) & 255); $__astroCompiler_M[$t348 + 3] = chr(($t349 >> 24) & 255);
$t350 = $l5 + 440; if ($t350 < 0 || $t350 + 4 > $__astroCompiler_N) __oob($t350);
$l4 = unpack('V', $__astroCompiler_M, $t350)[1];
__copy($__astroCompiler_M, $l10, ($l5 + 360) & 0xFFFFFFFF, 36);
$t351 = $l5 + 268; $t352 = $l4; if ($t351 < 0 || $t351 + 4 > $__astroCompiler_N) __oob($t351);
$__astroCompiler_M[$t351] = chr($t352 & 255); $__astroCompiler_M[$t351 + 1] = chr(($t352 >> 8) & 255); $__astroCompiler_M[$t351 + 2] = chr(($t352 >> 16) & 255); $__astroCompiler_M[$t351 + 3] = chr(($t352 >> 24) & 255);
C10757::f10757($l2, ($l5 + 228) & 0xFFFFFFFF);
break 5;
} while (false);
__copy($__astroCompiler_M, $l0, ($l5 + 360) & 0xFFFFFFFF, 36);
break 3;
} while (false);
$t353 = $l1 + 5; $t354 = $l13; if ($t353 < 0 || $t353 + 1 > $__astroCompiler_N) __oob($t353);
$__astroCompiler_M[$t353] = chr($t354 & 255);
$t355 = $l1; if ($t355 < 0 || $t355 + 4 > $__astroCompiler_N) __oob($t355);
$l4 = unpack('V', $__astroCompiler_M, $t355)[1];
$t356 = $l4 + 28; $t357 = $l14; if ($t356 < 0 || $t356 + 4 > $__astroCompiler_N) __oob($t356);
$__astroCompiler_M[$t356] = chr($t357 & 255); $__astroCompiler_M[$t356 + 1] = chr(($t357 >> 8) & 255); $__astroCompiler_M[$t356 + 2] = chr(($t357 >> 16) & 255); $__astroCompiler_M[$t356 + 3] = chr(($t357 >> 24) & 255);
$t358 = $l4 + 24; $t359 = $l15; if ($t358 < 0 || $t358 + 4 > $__astroCompiler_N) __oob($t358);
$__astroCompiler_M[$t358] = chr($t359 & 255); $__astroCompiler_M[$t358 + 1] = chr(($t359 >> 8) & 255); $__astroCompiler_M[$t358 + 2] = chr(($t359 >> 16) & 255); $__astroCompiler_M[$t358 + 3] = chr(($t359 >> 24) & 255);
$t360 = $l4 + 20; $t361 = $l16; if ($t360 < 0 || $t360 + 4 > $__astroCompiler_N) __oob($t360);
$__astroCompiler_M[$t360] = chr($t361 & 255); $__astroCompiler_M[$t360 + 1] = chr(($t361 >> 8) & 255); $__astroCompiler_M[$t360 + 2] = chr(($t361 >> 16) & 255); $__astroCompiler_M[$t360 + 3] = chr(($t361 >> 24) & 255);
C9084::f9084(($l5 + 360) & 0xFFFFFFFF, $l1);
$t362 = $l7; if ($t362 < 0 || $t362 + 8 > $__astroCompiler_N) __oob($t362);
$t363 = $l5 + 208; $t364 = unpack('P', $__astroCompiler_M, $t362)[1]; if ($t363 < 0 || $t363 + 8 > $__astroCompiler_N) __oob($t363);
__st64($__astroCompiler_M, $t363, $t364);
$t365 = $l7 + 8; if ($t365 < 0 || $t365 + 8 > $__astroCompiler_N) __oob($t365);
$t366 = $l5 + 216; $t367 = unpack('P', $__astroCompiler_M, $t365)[1]; if ($t366 < 0 || $t366 + 8 > $__astroCompiler_N) __oob($t366);
__st64($__astroCompiler_M, $t366, $t367);
do {
$t368 = $l5 + 360; if ($t368 < 0 || $t368 + 4 > $__astroCompiler_N) __oob($t368);
$l4 = unpack('V', $__astroCompiler_M, $t368)[1];
$t369 = ($l4 === 4294967294);
if ($t369) { break 1; }
$t370 = $l5 + 388; if ($t370 < 0 || $t370 + 8 > $__astroCompiler_N) __oob($t370);
$t371 = $l0 + 28; $t372 = unpack('P', $__astroCompiler_M, $t370)[1]; if ($t371 < 0 || $t371 + 8 > $__astroCompiler_N) __oob($t371);
__st64($__astroCompiler_M, $t371, $t372);
$t373 = $l5 + 380; if ($t373 < 0 || $t373 + 8 > $__astroCompiler_N) __oob($t373);
$t374 = $l0 + 20; $t375 = unpack('P', $__astroCompiler_M, $t373)[1]; if ($t374 < 0 || $t374 + 8 > $__astroCompiler_N) __oob($t374);
__st64($__astroCompiler_M, $t374, $t375);
$t376 = $l5 + 216; if ($t376 < 0 || $t376 + 8 > $__astroCompiler_N) __oob($t376);
$t377 = $l0 + 12; $t378 = unpack('P', $__astroCompiler_M, $t376)[1]; if ($t377 < 0 || $t377 + 8 > $__astroCompiler_N) __oob($t377);
__st64($__astroCompiler_M, $t377, $t378);
$t379 = $l5 + 208; if ($t379 < 0 || $t379 + 8 > $__astroCompiler_N) __oob($t379);
$t380 = $l0 + 4; $t381 = unpack('P', $__astroCompiler_M, $t379)[1]; if ($t380 < 0 || $t380 + 8 > $__astroCompiler_N) __oob($t380);
__st64($__astroCompiler_M, $t380, $t381);
$t382 = $l0; $t383 = $l4; if ($t382 < 0 || $t382 + 4 > $__astroCompiler_N) __oob($t382);
$__astroCompiler_M[$t382] = chr($t383 & 255); $__astroCompiler_M[$t382 + 1] = chr(($t383 >> 8) & 255); $__astroCompiler_M[$t382 + 2] = chr(($t383 >> 16) & 255); $__astroCompiler_M[$t382 + 3] = chr(($t383 >> 24) & 255);
break 3;
} while (false);
$t384 = $l5 + 216; if ($t384 < 0 || $t384 + 8 > $__astroCompiler_N) __oob($t384);
$t385 = $l6 + 8; $t386 = unpack('P', $__astroCompiler_M, $t384)[1]; if ($t385 < 0 || $t385 + 8 > $__astroCompiler_N) __oob($t385);
__st64($__astroCompiler_M, $t385, $t386);
$t387 = $l5 + 208; if ($t387 < 0 || $t387 + 8 > $__astroCompiler_N) __oob($t387);
$t388 = $l6; $t389 = unpack('P', $__astroCompiler_M, $t387)[1]; if ($t388 < 0 || $t388 + 8 > $__astroCompiler_N) __oob($t388);
__st64($__astroCompiler_M, $t388, $t389);
$t390 = $l5 + 400; $t391 = 9; if ($t390 < 0 || $t390 + 4 > $__astroCompiler_N) __oob($t390);
$__astroCompiler_M[$t390] = chr($t391 & 255); $__astroCompiler_M[$t390 + 1] = chr(($t391 >> 8) & 255); $__astroCompiler_M[$t390 + 2] = chr(($t391 >> 16) & 255); $__astroCompiler_M[$t390 + 3] = chr(($t391 >> 24) & 255);
C10757::f10757($l2, ($l5 + 400) & 0xFFFFFFFF);
break 3;
} while (false);
__copy($__astroCompiler_M, $l0, ($l5 + 360) & 0xFFFFFFFF, 36);
} while (false);
do {
$t392 = $l5 + 168; if ($t392 < 0 || $t392 + 4 > $__astroCompiler_N) __oob($t392);
$t393 = ((unpack('V', $__astroCompiler_M, $t392)[1]) === 4294967294);
if ($t393) { break 1; }
C9448::f9448(($l5 + 168) & 0xFFFFFFFF);
} while (false);
C7468::f7468(($l5 + 144) & 0xFFFFFFFF);
break 3;
} while (false);
$t394 = $l5 + 168; if ($t394 < 0 || $t394 + 4 > $__astroCompiler_N) __oob($t394);
$t395 = ((unpack('V', $__astroCompiler_M, $t394)[1]) === 4294967294);
if ($t395) { break 1; }
C9448::f9448(($l5 + 168) & 0xFFFFFFFF);
} while (false);
C7468::f7468(($l5 + 144) & 0xFFFFFFFF);
break 2;
} while (false);
C7422::f7422(($l5 + 112) & 0xFFFFFFFF);
break 4;
} while (false);
C7422::f7422(($l5 + 112) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7511::f7511($l5, $l1);
$t396 = $l5; if ($t396 < 0 || $t396 + 8 > $__astroCompiler_N) __oob($t396);
$t397 = $l0 + 28; $t398 = unpack('P', $__astroCompiler_M, $t396)[1]; if ($t397 < 0 || $t397 + 8 > $__astroCompiler_N) __oob($t397);
__st64($__astroCompiler_M, $t397, $t398);
$t399 = $l0; $t400 = 39; if ($t399 < 0 || $t399 + 4 > $__astroCompiler_N) __oob($t399);
$__astroCompiler_M[$t399] = chr($t400 & 255); $__astroCompiler_M[$t399 + 1] = chr(($t400 >> 8) & 255); $__astroCompiler_M[$t399 + 2] = chr(($t400 >> 16) & 255); $__astroCompiler_M[$t399 + 3] = chr(($t400 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 448) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
