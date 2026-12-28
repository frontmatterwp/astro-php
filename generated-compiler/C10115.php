<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10115 {
public static function f10115($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l4;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 6; }
} while (false);
C8874::f8874($l0, $l2, 1205858, 6);
break 6;
} while (false);
C8874::f8874($l0, $l2, 1205864, 4);
break 5;
} while (false);
C8874::f8874($l0, $l2, 1205868, 7);
break 4;
} while (false);
C8874::f8874($l0, $l2, 1205875, 8);
break 3;
} while (false);
C8874::f8874($l0, $l2, 1205883, 11);
break 2;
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
$t2 = C10116::f10116($l1);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = C10117::f10117($l1, 1205896);
$t5 = $t4;
if ($t5) { break 2; }
$t6 = C10117::f10117($l1, 1205916);
$t7 = $t6;
if ($t7) { break 3; }
$t8 = C10117::f10117($l1, 1205936);
$t9 = $t8;
if ($t9) { break 4; }
do {
$t10 = ($l4 !== 5);
if ($t10) { break 1; }
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1205956, 13);
do {
$t11 = $l3 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l4 === 4294967294);
if ($t12) { break 1; }
$t13 = $l3 + 44; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 28; $t15 = unpack('V', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 36; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 20; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l3 + 28; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l0 + 12; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l3 + 20; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 4; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l0; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
break 12;
} while (false);
C7489::f7489(($l3 + 16) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t27 = $l3 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l4 === 4294967294);
if ($t28) { break 1; }
$t29 = $l3 + 44; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 28; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 36; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 20; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 28; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 12; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l3 + 20; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 4; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l0; $t42 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 12;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t43 = $l3 + 16; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = ($l4 === 4294967294);
if ($t44) { break 1; }
$t45 = $l3 + 44; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 28; $t47 = unpack('V', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l3 + 36; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 20; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l3 + 28; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 12; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l3 + 20; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 4; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l0; $t58 = $l4; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 12;
} while (false);
C7489::f7489(($l3 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l2);
do {
$t59 = $l3 + 16; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l4 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = ($l4 === 4294967294);
if ($t60) { break 1; }
$t61 = $l3 + 44; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 28; $t63 = unpack('V', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l3 + 36; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 20; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l3 + 28; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 12; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l3 + 20; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 4; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l0; $t74 = $l4; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
break 12;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t75 = $l3 + 16; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l4 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = ($l4 === 4294967294);
if ($t76) { break 1; }
$t77 = $l3 + 44; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 28; $t79 = unpack('V', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l3 + 36; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 20; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l3 + 28; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 12; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l3 + 20; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 4; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l0; $t90 = $l4; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
break 12;
} while (false);
C7489::f7489(($l3 + 16) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF, $l2);
do {
$t91 = $l3 + 16; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l4 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = ($l4 === 4294967294);
if ($t92) { break 1; }
$t93 = $l3 + 44; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 28; $t95 = unpack('V', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l3 + 36; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l0 + 20; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l3 + 28; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l0 + 12; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l3 + 20; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l0 + 4; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l0; $t106 = $l4; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
break 12;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t107 = $l3 + 16; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l4 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = ($l4 === 4294967294);
if ($t108) { break 1; }
$t109 = $l3 + 44; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 28; $t111 = unpack('V', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l3 + 36; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 20; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l3 + 28; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l0 + 12; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
$t118 = $l3 + 20; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 4; $t120 = unpack('P', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
__st64($__astroCompiler_M, $t119, $t120);
$t121 = $l0; $t122 = $l4; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
break 12;
} while (false);
C7489::f7489(($l3 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, $l2);
do {
$t123 = $l3 + 16; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l1 = unpack('V', $__astroCompiler_M, $t123)[1];
$t124 = ($l1 === 4294967294);
if ($t124) { break 1; }
$t125 = $l3 + 44; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$t126 = $l0 + 28; $t127 = unpack('V', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l3 + 36; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l0 + 20; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
$t131 = $l3 + 28; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
$t132 = $l0 + 12; $t133 = unpack('P', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
__st64($__astroCompiler_M, $t132, $t133);
$t134 = $l3 + 20; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l0 + 4; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l0; $t138 = $l1; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
break 12;
} while (false);
C7486::f7486($l0, $l2, 41);
break 11;
} while (false);
$t139 = $l1 + 4; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = ((unpack('V', $__astroCompiler_M, $t139)[1]) === 1);
if ($t140) { break 5; }
break 6;
} while (false);
C8874::f8874($l0, $l2, 1205864, 4);
break 9;
} while (false);
C8874::f8874($l0, $l2, 1205868, 7);
break 8;
} while (false);
C8874::f8874($l0, $l2, 1205875, 8);
break 7;
} while (false);
C8874::f8874($l0, $l2, 1205883, 11);
break 6;
} while (false);
$t141 = $l1 + 1; if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$t142 = ord($__astroCompiler_M[$t141]);
if ($t142 === 0) { break 2; } elseif ($t142 === 1) { break 3; } else { break 1; }
} while (false);
$t143 = $l3 + 12; $t144 = ($l1 + 4) & 0xFFFFFFFF; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1205987, 6);
$t145 = $l3 + 16; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l4 = unpack('V', $__astroCompiler_M, $t145)[1];
$t146 = ($l4 === 4294967294);
if ($t146) { break 3; }
$t147 = $l3 + 44; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$t148 = $l0 + 28; $t149 = unpack('V', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l3 + 36; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
$t151 = $l0 + 20; $t152 = unpack('P', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
__st64($__astroCompiler_M, $t151, $t152);
$t153 = $l3 + 28; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l0 + 12; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l3 + 20; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 4; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l0; $t160 = $l4; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
break 4;
} while (false);
C8874::f8874($l0, $l2, 1205969, 10);
break 3;
} while (false);
C8874::f8874($l0, $l2, 1205979, 8);
break 2;
} while (false);
$t161 = $l3 + 20; $t162 = 303; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l3 + 16; $t164 = ($l3 + 12) & 0xFFFFFFFF; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
do {
$t165 = C9681::f9681($l2, 1050647, ($l3 + 16) & 0xFFFFFFFF);
$t166 = ($t165 === 0);
if ($t166) { break 1; }
$t167 = $l0 + 20; $t168 = 2147483648; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l0; $t170 = 4294967295; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
break 2;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t171 = $l3 + 16; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$l4 = unpack('V', $__astroCompiler_M, $t171)[1];
$t172 = ($l4 === 4294967294);
if ($t172) { break 1; }
$t173 = $l3 + 44; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$t174 = $l0 + 28; $t175 = unpack('V', $__astroCompiler_M, $t173)[1]; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l3 + 36; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l0 + 20; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
$t179 = $l3 + 28; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$t180 = $l0 + 12; $t181 = unpack('P', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
__st64($__astroCompiler_M, $t180, $t181);
$t182 = $l3 + 20; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
$t183 = $l0 + 4; $t184 = unpack('P', $__astroCompiler_M, $t182)[1]; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
__st64($__astroCompiler_M, $t183, $t184);
$t185 = $l0; $t186 = $l4; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
break 2;
} while (false);
C10119::f10119(($l3 + 16) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, $l2);
do {
$t187 = $l3 + 16; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$l1 = unpack('V', $__astroCompiler_M, $t187)[1];
$t188 = ($l1 === 4294967294);
if ($t188) { break 1; }
$t189 = $l3 + 44; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$t190 = $l0 + 28; $t191 = unpack('V', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$__astroCompiler_M[$t190] = chr($t191 & 255); $__astroCompiler_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroCompiler_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroCompiler_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l3 + 36; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
$t193 = $l0 + 20; $t194 = unpack('P', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
__st64($__astroCompiler_M, $t193, $t194);
$t195 = $l3 + 28; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
$t196 = $l0 + 12; $t197 = unpack('P', $__astroCompiler_M, $t195)[1]; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
__st64($__astroCompiler_M, $t196, $t197);
$t198 = $l3 + 20; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
$t199 = $l0 + 4; $t200 = unpack('P', $__astroCompiler_M, $t198)[1]; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
__st64($__astroCompiler_M, $t199, $t200);
$t201 = $l0; $t202 = $l1; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l0, $l2, 41);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
