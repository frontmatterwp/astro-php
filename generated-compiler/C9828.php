<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9828 {
public static function f9828($l0, $l1) {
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
$l10 = 0;
$l11 = 0;
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l3);
$l3 = $t3;
$t4 = $l2 + 17; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 12; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = $l3 & 255;
$t9 = $l2 + 16; $t10 = 2113664 >> ((($l5 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
C7437::f7437(($l2 + 64) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$t11 = $l2 + 69; if ($t11 < 0 || $t11 + 2 > $__astroCompiler_N) __oob($t11);
$t12 = (($l2 + 71) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l1 = ((ord($__astroCompiler_M[$t11]) | (ord($__astroCompiler_M[$t11 + 1]) << 8))) | (((ord($__astroCompiler_M[$t12])) << (16 & 31)) & 0xFFFFFFFF);
$t13 = $l2 + 76; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 72; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l2 + 68; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l3 = ord($__astroCompiler_M[$t15]);
do {
do {
do {
do {
$t16 = $l2 + 64; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l8 === 4294967294);
if ($t17) { break 1; }
$t18 = $l2 + 88; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 40; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 80; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l2 + 32; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l2 + 92; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l9 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l2 + 96; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('V', $__astroCompiler_M, $t25)[1];
break 2;
} while (false);
$t26 = $l2 + 60; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 56; $t29 = $l7; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 53; $t31 = $l1; if ($t30 < 0 || $t30 + 2 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255);
$t32 = $l2 + 55; $t33 = $l1 >> (16 & 31); if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = $l2 + 52; $t35 = $l3; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
do {
do {
$t36 = (($l3 & 255) === 5);
if ($t36) { break 1; }
$t37 = C7522::f7522(12);
$l11 = $t37;
$t38 = $l2 + 60; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l11 + 8; $t40 = unpack('V', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 52; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l11; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
break 2;
} while (false);
C8923::f8923(($l2 + 60) & 0xFFFFFFFF);
$l11 = $l7;
} while (false);
$t44 = $l2 + 48; $t45 = $l11; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C7555::f7555(($l2 + 64) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$l8 = 4294967295;
do {
do {
do {
$t46 = $l2 + 64; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l3 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = ($l3 === 4294967295);
if ($t47) { break 1; }
$t48 = $l2 + 76; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l2 + 32; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l2 + 84; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l2 + 40; $t53 = unpack('V', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 72; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l6 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l2 + 68; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l7 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l2 + 88; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l9 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l2 + 92; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l10 = unpack('V', $__astroCompiler_M, $t57)[1];
$l1 = 0;
break 2;
} while (false);
C7437::f7437(($l2 + 64) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$t58 = $l2 + 69; if ($t58 < 0 || $t58 + 2 > $__astroCompiler_N) __oob($t58);
$t59 = (($l2 + 71) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$l1 = ((ord($__astroCompiler_M[$t58]) | (ord($__astroCompiler_M[$t58 + 1]) << 8))) | (((ord($__astroCompiler_M[$t59])) << (16 & 31)) & 0xFFFFFFFF);
$t60 = $l2 + 76; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l6 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l2 + 72; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l7 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l2 + 68; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$l3 = ord($__astroCompiler_M[$t62]);
do {
$t63 = $l2 + 64; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l8 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = ($l8 === 4294967294);
if ($t64) { break 1; }
$t65 = $l2 + 88; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l2 + 40; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 80; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l2 + 32; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l2 + 92; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l9 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l2 + 96; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l10 = unpack('V', $__astroCompiler_M, $t72)[1];
break 2;
} while (false);
$t73 = $l2 + 108; $t74 = $l6; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 104; $t76 = $l7; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 101; $t78 = $l1; if ($t77 < 0 || $t77 + 2 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255);
$t79 = $l2 + 103; $t80 = $l1 >> (16 & 31); if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255);
$t81 = $l2 + 100; $t82 = $l3; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
do {
do {
$t83 = (($l3 & 255) === 5);
if ($t83) { break 1; }
$t84 = C7522::f7522(12);
$l6 = $t84;
$t85 = $l2 + 108; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l6 + 8; $t87 = unpack('V', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l2 + 100; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l6; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
break 2;
} while (false);
C8923::f8923(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$t91 = $l2 + 20; $t92 = $l6; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
do {
$t93 = C9829::f9829($l11, $l6);
$t94 = $t93;
if ($t94) { break 1; }
$l3 = 5;
$l7 = $l11;
break 5;
} while (false);
$t95 = $l11 + 1; if ($t95 < 0 || $t95 + 2 > $__astroCompiler_N) __oob($t95);
$t96 = (($l11 + 3) & 0xFFFFFFFF); if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$l1 = ((ord($__astroCompiler_M[$t95]) | (ord($__astroCompiler_M[$t95 + 1]) << 8))) | (((ord($__astroCompiler_M[$t96])) << (16 & 31)) & 0xFFFFFFFF);
$t97 = $l11 + 8; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l6 = unpack('V', $__astroCompiler_M, $t97)[1];
$t98 = $l11 + 4; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l7 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l11; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$l3 = ord($__astroCompiler_M[$t99]);
C8923::f8923(($l2 + 20) & 0xFFFFFFFF);
$l8 = 4294967294;
break 2;
} while (false);
C8883::f8883($l11);
} while (false);
C8885::f8885(($l2 + 48) & 0xFFFFFFFF);
$t100 = ($l8 === 4294967294);
if ($t100) { break 2; }
} while (false);
$t101 = $l2 + 40; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 24; $t103 = unpack('V', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l2 + 32; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 16; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = (($l0 + 7) & 0xFFFFFFFF); $t108 = $l1 >> (16 & 31); if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
$t109 = $l0 + 5; $t110 = $l1; if ($t109 < 0 || $t109 + 2 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255);
$t111 = $l0 + 32; $t112 = $l10; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l0 + 28; $t114 = $l9; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l0 + 12; $t116 = $l6; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l0 + 8; $t118 = $l7; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0 + 4; $t120 = $l3; if ($t119 < 0 || $t119 + 1 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255);
$t121 = $l0; $t122 = $l8; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
break 2;
} while (false);
$t123 = $l2 + 28; $t124 = $l6; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l2 + 24; $t126 = $l7; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l2 + 20; $t128 = $l3; if ($t127 < 0 || $t127 + 1 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255);
$t129 = $l2 + 21; $t130 = $l1; if ($t129 < 0 || $t129 + 2 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255);
$t131 = $l2 + 23; $t132 = $l1 >> (16 & 31); if ($t131 < 0 || $t131 + 1 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255);
C9721::f9721(($l2 + 64) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
do {
$t133 = $l2 + 64; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l1 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = ($l1 === 4294967295);
if ($t134) { break 1; }
$t135 = $l2 + 84; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$t136 = $l0 + 24; $t137 = unpack('V', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l2 + 76; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
$t139 = $l0 + 16; $t140 = unpack('P', $__astroCompiler_M, $t138)[1]; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
__st64($__astroCompiler_M, $t139, $t140);
$t141 = $l2 + 68; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
$t142 = $l0 + 8; $t143 = unpack('P', $__astroCompiler_M, $t141)[1]; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
$t144 = $l2 + 88; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
$t145 = $l0 + 28; $t146 = unpack('P', $__astroCompiler_M, $t144)[1]; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__st64($__astroCompiler_M, $t145, $t146);
$t147 = $l0 + 4; $t148 = $l1; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l0; $t150 = 4294967295; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
C8883::f8883(($l2 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
$t151 = $l2 + 28; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$t152 = $l0 + 12; $t153 = unpack('V', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l2 + 20; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l0 + 4; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
$t157 = $l0; $t158 = 4294967294; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
} while (false);
do {
$t159 = $l2 + 17; if ($t159 < 0 || $t159 + 1 > $__astroCompiler_N) __oob($t159);
$l0 = ord($__astroCompiler_M[$t159]);
$t160 = ($l0 === 255);
if ($t160) { break 1; }
$t161 = $l2 + 12; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t161)[1]);
} while (false);
C11463::f11463($l5, $l4);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
