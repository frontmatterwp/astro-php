<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8994 {
public static function f8994($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
$t0 = $l7 + 4; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = C8995::f8995($l1, ($l7 + 4) & 0xFFFFFFFF);
$l8 = $t2;
C8996::f8996(($l7 + 4) & 0xFFFFFFFF);
do {
do {
$t3 = ($l8 === 0);
if ($t3) { break 1; }
C8716::f8716(($l7 + 4) & 0xFFFFFFFF, $l1, $l6);
$t4 = $l7 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l1 === 4294967294);
if ($t5) { break 1; }
$t6 = $l7 + 32; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 28; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l7 + 24; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 20; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l7 + 16; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 12; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l7 + 8; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 4; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l0; $t19 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
$t20 = $l7 + 36; $t21 = 0; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
$t22 = $l7 + 28; $t23 = 4575657221408423937; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l7 + 20; $t25 = 4575657221408423937; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l7 + 12; $t27 = 4575657221408423937; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l7 + 4; $t29 = 4575657221408423937; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = C8997::f8997($l2, ($l7 + 4) & 0xFFFFFFFF);
$l1 = $t30;
$t31 = $l7 + 40; $t32 = 4575657221408423987; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
C8998::f8998(($l7 + 4) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF);
$t33 = C8999::f8999($l3, ($l7 + 4) & 0xFFFFFFFF);
$l8 = $t33;
C9000::f9000(($l7 + 4) & 0xFFFFFFFF);
$t34 = $l7 + 40; $t35 = 4294967294; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
C9001::f9001(($l7 + 4) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF);
$t36 = C9002::f9002($l4, ($l7 + 4) & 0xFFFFFFFF);
$l9 = $t36;
C9003::f9003(($l7 + 4) & 0xFFFFFFFF);
do {
do {
$t37 = $l1;
if ($t37) { break 1; }
$t38 = $l8;
if ($t38) { break 1; }
$t39 = ($l9 === 0);
if ($t39) { break 2; }
} while (false);
C8874::f8874(($l7 + 4) & 0xFFFFFFFF, $l6, 1204328, 1);
do {
$t40 = $l7 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l1 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l1 === 4294967294);
if ($t41) { break 1; }
$t42 = $l7 + 32; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 28; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l7 + 24; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 20; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l7 + 16; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 12; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l7 + 8; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 4; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l0; $t55 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
break 3;
} while (false);
C8720::f8720(($l7 + 4) & 0xFFFFFFFF, $l2, $l6);
do {
$t56 = $l7 + 4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l1 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = ($l1 === 4294967294);
if ($t57) { break 1; }
$t58 = $l7 + 32; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 28; $t60 = unpack('V', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l7 + 24; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 20; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l7 + 16; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 12; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l7 + 8; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 4; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l0; $t71 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
break 3;
} while (false);
do {
do {
do {
$t72 = $l8;
if ($t72) { break 1; }
$t73 = ($l9 === 0);
if ($t73) { break 4; }
C7476::f7476(($l7 + 4) & 0xFFFFFFFF, $l6, 47, 1);
$t74 = $l7 + 4; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l1 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = ($l1 === 4294967294);
if ($t75) { break 2; }
break 3;
} while (false);
C7476::f7476(($l7 + 4) & 0xFFFFFFFF, $l6, 47, 1);
$t76 = $l7 + 4; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l1 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = ($l1 !== 4294967294);
if ($t77) { break 2; }
C8719::f8719(($l7 + 4) & 0xFFFFFFFF, $l3, $l6);
do {
$t78 = $l7 + 4; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l1 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = ($l1 === 4294967294);
if ($t79) { break 1; }
$t80 = $l7 + 32; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 28; $t82 = unpack('V', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l7 + 24; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 20; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l7 + 16; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 12; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l7 + 8; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 4; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l0; $t93 = $l1; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
break 5;
} while (false);
$t94 = ($l9 === 0);
if ($t94) { break 3; }
} while (false);
C7476::f7476(($l7 + 4) & 0xFFFFFFFF, $l6, 47, 1);
do {
$t95 = $l7 + 4; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l1 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = ($l1 === 4294967294);
if ($t96) { break 1; }
$t97 = $l7 + 32; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 28; $t99 = unpack('V', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l7 + 24; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 20; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l7 + 16; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 12; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l7 + 8; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 4; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l0; $t110 = $l1; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
break 4;
} while (false);
C8717::f8717(($l7 + 4) & 0xFFFFFFFF, $l4, $l6);
$t111 = $l7 + 4; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l1 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = ($l1 === 4294967294);
if ($t112) { break 2; }
$t113 = $l7 + 32; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$t114 = $l0 + 28; $t115 = unpack('V', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l7 + 24; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
$t117 = $l0 + 20; $t118 = unpack('P', $__astroCompiler_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
__st64($__astroCompiler_M, $t117, $t118);
$t119 = $l7 + 16; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
$t120 = $l0 + 12; $t121 = unpack('P', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
$t122 = $l7 + 8; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l0 + 4; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l0; $t126 = $l1; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
break 3;
} while (false);
$t127 = $l7 + 32; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l6 = unpack('V', $__astroCompiler_M, $t127)[1];
$t128 = $l7 + 72; $t129 = $l6; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l7 + 24; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$l10 = unpack('P', $__astroCompiler_M, $t130)[1];
$t131 = $l7 + 64; $t132 = $l10; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l7 + 16; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$l11 = unpack('P', $__astroCompiler_M, $t133)[1];
$t134 = $l7 + 56; $t135 = $l11; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l7 + 8; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$l12 = unpack('P', $__astroCompiler_M, $t136)[1];
$t137 = $l7 + 48; $t138 = $l12; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
$t139 = $l0; $t140 = $l1; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l0 + 4; $t142 = $l12; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
$t143 = $l0 + 12; $t144 = $l11; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l0 + 20; $t146 = $l10; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__st64($__astroCompiler_M, $t145, $t146);
$t147 = $l0 + 28; $t148 = $l6; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
break 2;
} while (false);
do {
$t149 = $l5; if ($t149 < 0 || $t149 + 1 > $__astroCompiler_N) __oob($t149);
$t150 = $l5 + 1; if ($t150 < 0 || $t150 + 1 > $__astroCompiler_N) __oob($t150);
$t151 = (((ord($__astroCompiler_M[$t149])) | (ord($__astroCompiler_M[$t150]))) === 0);
if ($t151) { break 1; }
C8874::f8874(($l7 + 4) & 0xFFFFFFFF, $l6, 1204328, 1);
do {
$t152 = $l7 + 4; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$l1 = unpack('V', $__astroCompiler_M, $t152)[1];
$t153 = ($l1 === 4294967294);
if ($t153) { break 1; }
$t154 = $l7 + 32; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$t155 = $l0 + 28; $t156 = unpack('V', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l7 + 24; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
$t158 = $l0 + 20; $t159 = unpack('P', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
$t160 = $l7 + 16; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
$t161 = $l0 + 12; $t162 = unpack('P', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
__st64($__astroCompiler_M, $t161, $t162);
$t163 = $l7 + 8; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
$t164 = $l0 + 4; $t165 = unpack('P', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
$t166 = $l0; $t167 = $l1; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$__astroCompiler_M[$t166] = chr($t167 & 255); $__astroCompiler_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroCompiler_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroCompiler_M[$t166 + 3] = chr(($t167 >> 24) & 255);
break 3;
} while (false);
C8718::f8718(($l7 + 4) & 0xFFFFFFFF, $l5, $l6);
$t168 = $l7 + 4; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$l1 = unpack('V', $__astroCompiler_M, $t168)[1];
$t169 = ($l1 === 4294967294);
if ($t169) { break 1; }
$t170 = $l7 + 32; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$t171 = $l0 + 28; $t172 = unpack('V', $__astroCompiler_M, $t170)[1]; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l7 + 24; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
$t174 = $l0 + 20; $t175 = unpack('P', $__astroCompiler_M, $t173)[1]; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
__st64($__astroCompiler_M, $t174, $t175);
$t176 = $l7 + 16; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l0 + 12; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
$t179 = $l7 + 8; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$t180 = $l0 + 4; $t181 = unpack('P', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
__st64($__astroCompiler_M, $t180, $t181);
$t182 = $l0; $t183 = $l1; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255); $__astroCompiler_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroCompiler_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroCompiler_M[$t182 + 3] = chr(($t183 >> 24) & 255);
break 2;
} while (false);
$t184 = $l0; $t185 = 4294967294; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$__astroCompiler_M[$t184] = chr($t185 & 255); $__astroCompiler_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroCompiler_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroCompiler_M[$t184 + 3] = chr(($t185 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l7 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
