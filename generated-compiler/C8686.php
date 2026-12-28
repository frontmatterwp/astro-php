<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8686 {
public static function f8686($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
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
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 6; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 11; } elseif ($t1 === 6) { break 5; } else { break 1; }
} while (false);
C8874::f8874($l0, $l2, 1207736, 12);
break 14;
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = unpack('V', $__astroCompiler_M, $t4)[1];
if ($t5 === 0) { break 5; } elseif ($t5 === 1) { break 6; } elseif ($t5 === 2) { break 7; } elseif ($t5 === 3) { break 8; } else { break 5; }
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('g', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l9 = unpack('g', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l10 = unpack('g', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('g', $__astroCompiler_M, $t10)[1];
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1205317, 6);
do {
$t12 = $l3 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l4 === 4294967294);
if ($t13) { break 1; }
$t14 = $l3 + 44; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 28; $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 36; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 20; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l3 + 28; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 12; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l3 + 20; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 4; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l0; $t27 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 13;
} while (false);
$t28 = (($l1 << (2 & 31)) & 0xFFFFFFFF) + 1220596; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 1220588; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t28)[1], ord($__astroCompiler_M[$t29]));
do {
$t30 = $l3 + 16; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l1 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l1 === 4294967294);
if ($t31) { break 1; }
$t32 = $l3 + 44; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 28; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 36; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 20; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l3 + 28; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 12; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l3 + 20; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 4; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l0; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 13;
} while (false);
C7486::f7486(($l3 + 16) & 0xFFFFFFFF, $l2, 32);
do {
$t46 = $l3 + 16; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l1 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = ($l1 === 4294967294);
if ($t47) { break 1; }
$t48 = $l3 + 44; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 28; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l3 + 36; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 20; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l3 + 28; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 12; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l3 + 20; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 4; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l0; $t61 = $l1; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
break 13;
} while (false);
C10019::f10019(($l3 + 16) & 0xFFFFFFFF, $l7, $l2);
do {
$t62 = $l3 + 16; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l1 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l1 === 4294967294);
if ($t63) { break 1; }
$t64 = $l3 + 44; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 28; $t66 = unpack('V', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l3 + 36; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 20; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l3 + 28; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 12; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l3 + 20; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 4; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l0; $t77 = $l1; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
break 13;
} while (false);
C7486::f7486(($l3 + 16) & 0xFFFFFFFF, $l2, 32);
do {
$t78 = $l3 + 16; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l1 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = ($l1 === 4294967294);
if ($t79) { break 1; }
$t80 = $l3 + 44; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 28; $t82 = unpack('V', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 36; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 20; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l3 + 28; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 12; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l3 + 20; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 4; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l0; $t93 = $l1; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
break 13;
} while (false);
C10019::f10019(($l3 + 16) & 0xFFFFFFFF, $l10, $l2);
do {
$t94 = $l3 + 16; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l1 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = ($l1 === 4294967294);
if ($t95) { break 1; }
$t96 = $l3 + 44; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = $l0 + 28; $t98 = unpack('V', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 36; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l0 + 20; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l3 + 28; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l0 + 12; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l3 + 20; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l0 + 4; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l0; $t109 = $l1; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
break 13;
} while (false);
C7486::f7486(($l3 + 16) & 0xFFFFFFFF, $l2, 32);
do {
$t110 = $l3 + 16; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l1 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = ($l1 === 4294967294);
if ($t111) { break 1; }
$t112 = $l3 + 44; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 28; $t114 = unpack('V', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l3 + 36; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l0 + 20; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
$t118 = $l3 + 28; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 12; $t120 = unpack('P', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
__st64($__astroCompiler_M, $t119, $t120);
$t121 = $l3 + 20; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l0 + 4; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
$t124 = $l0; $t125 = $l1; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
break 13;
} while (false);
C10019::f10019(($l3 + 16) & 0xFFFFFFFF, $l9, $l2);
do {
$t126 = $l3 + 16; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l1 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = ($l1 === 4294967294);
if ($t127) { break 1; }
$t128 = $l3 + 44; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$t129 = $l0 + 28; $t130 = unpack('V', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l3 + 36; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
$t132 = $l0 + 20; $t133 = unpack('P', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
__st64($__astroCompiler_M, $t132, $t133);
$t134 = $l3 + 28; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l0 + 12; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l3 + 20; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
$t138 = $l0 + 4; $t139 = unpack('P', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$t140 = $l0; $t141 = $l1; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
break 13;
} while (false);
do {
do {
$t142 = ($l8 != $l8);
if ($t142) { break 1; }
$t143 = (((int)(((abs((__f32($l8 + (-1.0))))) > (1.1920928955078125E-7)))) === 0);
if ($t143) { break 2; }
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 47, 1);
do {
$t144 = $l3 + 16; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l1 = unpack('V', $__astroCompiler_M, $t144)[1];
$t145 = ($l1 === 4294967294);
if ($t145) { break 1; }
$t146 = $l3 + 44; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$t147 = $l0 + 28; $t148 = unpack('V', $__astroCompiler_M, $t146)[1]; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l3 + 36; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
$t150 = $l0 + 20; $t151 = unpack('P', $__astroCompiler_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$t152 = $l3 + 28; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$t153 = $l0 + 12; $t154 = unpack('P', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
$t155 = $l3 + 20; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 4; $t157 = unpack('P', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
$t158 = $l0; $t159 = $l1; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255); $__astroCompiler_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroCompiler_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroCompiler_M[$t158 + 3] = chr(($t159 >> 24) & 255);
break 14;
} while (false);
C10019::f10019(($l3 + 16) & 0xFFFFFFFF, $l8, $l2);
$t160 = $l3 + 16; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l1 = unpack('V', $__astroCompiler_M, $t160)[1];
$t161 = ($l1 === 4294967294);
if ($t161) { break 1; }
$t162 = $l3 + 44; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 28; $t164 = unpack('V', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l3 + 36; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
$t166 = $l0 + 20; $t167 = unpack('P', $__astroCompiler_M, $t165)[1]; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
__st64($__astroCompiler_M, $t166, $t167);
$t168 = $l3 + 28; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
$t169 = $l0 + 12; $t170 = unpack('P', $__astroCompiler_M, $t168)[1]; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
__st64($__astroCompiler_M, $t169, $t170);
$t171 = $l3 + 20; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
$t172 = $l0 + 4; $t173 = unpack('P', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
$t174 = $l0; $t175 = $l1; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
break 13;
} while (false);
C7486::f7486($l0, $l2, 41);
break 12;
} while (false);
$t176 = $l1 + 4; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
C10239::f10239(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t176)[1]);
$t177 = C10240::f10240(($l3 + 16) & 0xFFFFFFFF);
$l1 = $t177;
$t178 = $l3 + 4; $t179 = 1; if ($t178 < 0 || $t178 + 1 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255);
$t180 = $l3 + 5; $t181 = $l1; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
C8686::f8686($l0, ($l3 + 4) & 0xFFFFFFFF, $l2);
C8883::f8883(($l3 + 4) & 0xFFFFFFFF);
break 11;
} while (false);
C10241::f10241($l0, ($l1 + 1) & 0xFFFFFFFF, $l2);
break 10;
} while (false);
$t182 = $l1 + 4; if ($t182 < 0 || $t182 + 1 > $__astroCompiler_N) __oob($t182);
$l4 = ord($__astroCompiler_M[$t182]);
$t183 = ($l4 === 255);
if ($t183) { break 6; }
do {
do {
do {
do {
$t184 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 87, 16384);
$t185 = $t184;
if ($t185) { break 1; }
$t186 = $l1 + 3; if ($t186 < 0 || $t186 + 1 > $__astroCompiler_N) __oob($t186);
$l4 = (((ord($__astroCompiler_M[$t186])) << (8 & 31)) & 0xFFFFFFFF) | $l4;
$t187 = $l1 + 2; if ($t187 < 0 || $t187 + 1 > $__astroCompiler_N) __oob($t187);
$t188 = $l1 + 1; if ($t188 < 0 || $t188 + 1 > $__astroCompiler_N) __oob($t188);
$l1 = (((ord($__astroCompiler_M[$t187])) << (16 & 31)) & 0xFFFFFFFF) | (((ord($__astroCompiler_M[$t188])) << (24 & 31)) & 0xFFFFFFFF);
$l5 = $l4 | $l1;
$t189 = $l3; $t190 = $l5; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255); $__astroCompiler_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroCompiler_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroCompiler_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$l1 = (($l4 >> (4 & 31)) & 255) | (($l1 >> (12 & 31)) & 65280);
$t191 = $l3 + 4; $t192 = $l1; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$__astroCompiler_M[$t191] = chr($t192 & 255); $__astroCompiler_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroCompiler_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroCompiler_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$t193 = C10242::f10242($l1);
$t194 = ($l5 === $t193);
if ($t194) { break 2; }
$t195 = $l3 + 20; $t196 = 109; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l3 + 16; $t198 = $l3; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255); $__astroCompiler_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroCompiler_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroCompiler_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = C9681::f9681($l2, 1207768, ($l3 + 16) & 0xFFFFFFFF);
$t200 = ($t199 === 0);
if ($t200) { break 11; }
$t201 = $l0 + 20; $t202 = 2147483648; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l0; $t204 = 4294967295; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255); $__astroCompiler_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroCompiler_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroCompiler_M[$t203 + 3] = chr(($t204 >> 24) & 255);
break 13;
} while (false);
do {
$t205 = $l2 + 228; if ($t205 < 0 || $t205 + 1 > $__astroCompiler_N) __oob($t205);
$t206 = ((ord($__astroCompiler_M[$t205])) !== 1);
if ($t206) { break 1; }
$t207 = $l1 + 1; if ($t207 < 0 || $t207 + 1 > $__astroCompiler_N) __oob($t207);
$t208 = (ord($__astroCompiler_M[$t207])) & 255;
if ($t208) { break 1; }
$t209 = $l1 + 2; if ($t209 < 0 || $t209 + 1 > $__astroCompiler_N) __oob($t209);
$t210 = (ord($__astroCompiler_M[$t209])) & 255;
if ($t210) { break 1; }
$t211 = $l1 + 3; if ($t211 < 0 || $t211 + 1 > $__astroCompiler_N) __oob($t211);
$t212 = ((((ord($__astroCompiler_M[$t211])) | $l4) & 255) === 0);
if ($t212) { break 3; }
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1204529, 5);
$t213 = $l3 + 16; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$l5 = unpack('V', $__astroCompiler_M, $t213)[1];
$t214 = ($l5 === 4294967294);
if ($t214) { break 3; }
$t215 = $l3 + 44; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$t216 = $l0 + 28; $t217 = unpack('V', $__astroCompiler_M, $t215)[1]; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$__astroCompiler_M[$t216] = chr($t217 & 255); $__astroCompiler_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroCompiler_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroCompiler_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l3 + 36; if ($t218 < 0 || $t218 + 8 > $__astroCompiler_N) __oob($t218);
$t219 = $l0 + 20; $t220 = unpack('P', $__astroCompiler_M, $t218)[1]; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
__st64($__astroCompiler_M, $t219, $t220);
$t221 = $l3 + 28; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
$t222 = $l0 + 12; $t223 = unpack('P', $__astroCompiler_M, $t221)[1]; if ($t222 < 0 || $t222 + 8 > $__astroCompiler_N) __oob($t222);
__st64($__astroCompiler_M, $t222, $t223);
$t224 = $l3 + 20; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
$t225 = $l0 + 4; $t226 = unpack('P', $__astroCompiler_M, $t224)[1]; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
__st64($__astroCompiler_M, $t225, $t226);
$t227 = $l0; $t228 = $l5; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255); $__astroCompiler_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroCompiler_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroCompiler_M[$t227 + 3] = chr(($t228 >> 24) & 255);
break 12;
} while (false);
$t229 = $l3 + 20; $t230 = 109; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$__astroCompiler_M[$t229] = chr($t230 & 255); $__astroCompiler_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroCompiler_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroCompiler_M[$t229 + 3] = chr(($t230 >> 24) & 255);
$t231 = $l3 + 16; $t232 = ($l3 + 4) & 0xFFFFFFFF; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$__astroCompiler_M[$t231] = chr($t232 & 255); $__astroCompiler_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroCompiler_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroCompiler_M[$t231 + 3] = chr(($t232 >> 24) & 255);
$t233 = C9681::f9681($l2, 1207778, ($l3 + 16) & 0xFFFFFFFF);
$t234 = ($t233 === 0);
if ($t234) { break 9; }
$t235 = $l0 + 20; $t236 = 2147483648; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$__astroCompiler_M[$t235] = chr($t236 & 255); $__astroCompiler_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroCompiler_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroCompiler_M[$t235 + 3] = chr(($t236 >> 24) & 255);
$t237 = $l0; $t238 = 4294967295; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$__astroCompiler_M[$t237] = chr($t238 & 255); $__astroCompiler_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroCompiler_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroCompiler_M[$t237 + 3] = chr(($t238 >> 24) & 255);
break 11;
} while (false);
C8874::f8874($l0, $l2, 1207788, 11);
break 10;
} while (false);
$t239 = $l3 + 20; $t240 = 298; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255); $__astroCompiler_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroCompiler_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroCompiler_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l3 + 16; $t242 = ($l1 + 1) & 0xFFFFFFFF; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$__astroCompiler_M[$t241] = chr($t242 & 255); $__astroCompiler_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroCompiler_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroCompiler_M[$t241 + 3] = chr(($t242 >> 24) & 255);
do {
$t243 = C9681::f9681($l2, 1050647, ($l3 + 16) & 0xFFFFFFFF);
$t244 = ($t243 === 0);
if ($t244) { break 1; }
$t245 = $l0 + 20; $t246 = 2147483648; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
$t247 = $l0; $t248 = 4294967295; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$__astroCompiler_M[$t247] = chr($t248 & 255); $__astroCompiler_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroCompiler_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroCompiler_M[$t247 + 3] = chr(($t248 >> 24) & 255);
break 10;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t249 = $l3 + 16; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$l5 = unpack('V', $__astroCompiler_M, $t249)[1];
$t250 = ($l5 === 4294967294);
if ($t250) { break 1; }
$t251 = $l3 + 44; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$t252 = $l0 + 28; $t253 = unpack('V', $__astroCompiler_M, $t251)[1]; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$__astroCompiler_M[$t252] = chr($t253 & 255); $__astroCompiler_M[$t252 + 1] = chr(($t253 >> 8) & 255); $__astroCompiler_M[$t252 + 2] = chr(($t253 >> 16) & 255); $__astroCompiler_M[$t252 + 3] = chr(($t253 >> 24) & 255);
$t254 = $l3 + 36; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
$t255 = $l0 + 20; $t256 = unpack('P', $__astroCompiler_M, $t254)[1]; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
__st64($__astroCompiler_M, $t255, $t256);
$t257 = $l3 + 28; if ($t257 < 0 || $t257 + 8 > $__astroCompiler_N) __oob($t257);
$t258 = $l0 + 12; $t259 = unpack('P', $__astroCompiler_M, $t257)[1]; if ($t258 < 0 || $t258 + 8 > $__astroCompiler_N) __oob($t258);
__st64($__astroCompiler_M, $t258, $t259);
$t260 = $l3 + 20; if ($t260 < 0 || $t260 + 8 > $__astroCompiler_N) __oob($t260);
$t261 = $l0 + 4; $t262 = unpack('P', $__astroCompiler_M, $t260)[1]; if ($t261 < 0 || $t261 + 8 > $__astroCompiler_N) __oob($t261);
__st64($__astroCompiler_M, $t261, $t262);
$t263 = $l0; $t264 = $l5; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
break 10;
} while (false);
$t265 = $l3 + 20; $t266 = 298; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255); $__astroCompiler_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroCompiler_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroCompiler_M[$t265 + 3] = chr(($t266 >> 24) & 255);
$t267 = $l3 + 16; $t268 = ($l1 + 2) & 0xFFFFFFFF; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$__astroCompiler_M[$t267] = chr($t268 & 255); $__astroCompiler_M[$t267 + 1] = chr(($t268 >> 8) & 255); $__astroCompiler_M[$t267 + 2] = chr(($t268 >> 16) & 255); $__astroCompiler_M[$t267 + 3] = chr(($t268 >> 24) & 255);
do {
$t269 = C9681::f9681($l2, 1050647, ($l3 + 16) & 0xFFFFFFFF);
$t270 = ($t269 === 0);
if ($t270) { break 1; }
$t271 = $l0 + 20; $t272 = 2147483648; if ($t271 < 0 || $t271 + 4 > $__astroCompiler_N) __oob($t271);
$__astroCompiler_M[$t271] = chr($t272 & 255); $__astroCompiler_M[$t271 + 1] = chr(($t272 >> 8) & 255); $__astroCompiler_M[$t271 + 2] = chr(($t272 >> 16) & 255); $__astroCompiler_M[$t271 + 3] = chr(($t272 >> 24) & 255);
$t273 = $l0; $t274 = 4294967295; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$__astroCompiler_M[$t273] = chr($t274 & 255); $__astroCompiler_M[$t273 + 1] = chr(($t274 >> 8) & 255); $__astroCompiler_M[$t273 + 2] = chr(($t274 >> 16) & 255); $__astroCompiler_M[$t273 + 3] = chr(($t274 >> 24) & 255);
break 10;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t275 = $l3 + 16; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$l5 = unpack('V', $__astroCompiler_M, $t275)[1];
$t276 = ($l5 === 4294967294);
if ($t276) { break 1; }
$t277 = $l3 + 44; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$t278 = $l0 + 28; $t279 = unpack('V', $__astroCompiler_M, $t277)[1]; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$__astroCompiler_M[$t278] = chr($t279 & 255); $__astroCompiler_M[$t278 + 1] = chr(($t279 >> 8) & 255); $__astroCompiler_M[$t278 + 2] = chr(($t279 >> 16) & 255); $__astroCompiler_M[$t278 + 3] = chr(($t279 >> 24) & 255);
$t280 = $l3 + 36; if ($t280 < 0 || $t280 + 8 > $__astroCompiler_N) __oob($t280);
$t281 = $l0 + 20; $t282 = unpack('P', $__astroCompiler_M, $t280)[1]; if ($t281 < 0 || $t281 + 8 > $__astroCompiler_N) __oob($t281);
__st64($__astroCompiler_M, $t281, $t282);
$t283 = $l3 + 28; if ($t283 < 0 || $t283 + 8 > $__astroCompiler_N) __oob($t283);
$t284 = $l0 + 12; $t285 = unpack('P', $__astroCompiler_M, $t283)[1]; if ($t284 < 0 || $t284 + 8 > $__astroCompiler_N) __oob($t284);
__st64($__astroCompiler_M, $t284, $t285);
$t286 = $l3 + 20; if ($t286 < 0 || $t286 + 8 > $__astroCompiler_N) __oob($t286);
$t287 = $l0 + 4; $t288 = unpack('P', $__astroCompiler_M, $t286)[1]; if ($t287 < 0 || $t287 + 8 > $__astroCompiler_N) __oob($t287);
__st64($__astroCompiler_M, $t287, $t288);
$t289 = $l0; $t290 = $l5; if ($t289 < 0 || $t289 + 4 > $__astroCompiler_N) __oob($t289);
$__astroCompiler_M[$t289] = chr($t290 & 255); $__astroCompiler_M[$t289 + 1] = chr(($t290 >> 8) & 255); $__astroCompiler_M[$t289 + 2] = chr(($t290 >> 16) & 255); $__astroCompiler_M[$t289 + 3] = chr(($t290 >> 24) & 255);
break 10;
} while (false);
$t291 = $l3 + 20; $t292 = 298; if ($t291 < 0 || $t291 + 4 > $__astroCompiler_N) __oob($t291);
$__astroCompiler_M[$t291] = chr($t292 & 255); $__astroCompiler_M[$t291 + 1] = chr(($t292 >> 8) & 255); $__astroCompiler_M[$t291 + 2] = chr(($t292 >> 16) & 255); $__astroCompiler_M[$t291 + 3] = chr(($t292 >> 24) & 255);
$t293 = $l3 + 16; $t294 = ($l1 + 3) & 0xFFFFFFFF; if ($t293 < 0 || $t293 + 4 > $__astroCompiler_N) __oob($t293);
$__astroCompiler_M[$t293] = chr($t294 & 255); $__astroCompiler_M[$t293 + 1] = chr(($t294 >> 8) & 255); $__astroCompiler_M[$t293 + 2] = chr(($t294 >> 16) & 255); $__astroCompiler_M[$t293 + 3] = chr(($t294 >> 24) & 255);
do {
$t295 = C9681::f9681($l2, 1050647, ($l3 + 16) & 0xFFFFFFFF);
$t296 = ($t295 === 0);
if ($t296) { break 1; }
$t297 = $l0 + 20; $t298 = 2147483648; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
$__astroCompiler_M[$t297] = chr($t298 & 255); $__astroCompiler_M[$t297 + 1] = chr(($t298 >> 8) & 255); $__astroCompiler_M[$t297 + 2] = chr(($t298 >> 16) & 255); $__astroCompiler_M[$t297 + 3] = chr(($t298 >> 24) & 255);
$t299 = $l0; $t300 = 4294967295; if ($t299 < 0 || $t299 + 4 > $__astroCompiler_N) __oob($t299);
$__astroCompiler_M[$t299] = chr($t300 & 255); $__astroCompiler_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroCompiler_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroCompiler_M[$t299 + 3] = chr(($t300 >> 24) & 255);
break 10;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t301 = $l3 + 16; if ($t301 < 0 || $t301 + 4 > $__astroCompiler_N) __oob($t301);
$l1 = unpack('V', $__astroCompiler_M, $t301)[1];
$t302 = ($l1 === 4294967294);
if ($t302) { break 1; }
$t303 = $l3 + 44; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$t304 = $l0 + 28; $t305 = unpack('V', $__astroCompiler_M, $t303)[1]; if ($t304 < 0 || $t304 + 4 > $__astroCompiler_N) __oob($t304);
$__astroCompiler_M[$t304] = chr($t305 & 255); $__astroCompiler_M[$t304 + 1] = chr(($t305 >> 8) & 255); $__astroCompiler_M[$t304 + 2] = chr(($t305 >> 16) & 255); $__astroCompiler_M[$t304 + 3] = chr(($t305 >> 24) & 255);
$t306 = $l3 + 36; if ($t306 < 0 || $t306 + 8 > $__astroCompiler_N) __oob($t306);
$t307 = $l0 + 20; $t308 = unpack('P', $__astroCompiler_M, $t306)[1]; if ($t307 < 0 || $t307 + 8 > $__astroCompiler_N) __oob($t307);
__st64($__astroCompiler_M, $t307, $t308);
$t309 = $l3 + 28; if ($t309 < 0 || $t309 + 8 > $__astroCompiler_N) __oob($t309);
$t310 = $l0 + 12; $t311 = unpack('P', $__astroCompiler_M, $t309)[1]; if ($t310 < 0 || $t310 + 8 > $__astroCompiler_N) __oob($t310);
__st64($__astroCompiler_M, $t310, $t311);
$t312 = $l3 + 20; if ($t312 < 0 || $t312 + 8 > $__astroCompiler_N) __oob($t312);
$t313 = $l0 + 4; $t314 = unpack('P', $__astroCompiler_M, $t312)[1]; if ($t313 < 0 || $t313 + 8 > $__astroCompiler_N) __oob($t313);
__st64($__astroCompiler_M, $t313, $t314);
$t315 = $l0; $t316 = $l1; if ($t315 < 0 || $t315 + 4 > $__astroCompiler_N) __oob($t315);
$__astroCompiler_M[$t315] = chr($t316 & 255); $__astroCompiler_M[$t315 + 1] = chr(($t316 >> 8) & 255); $__astroCompiler_M[$t315 + 2] = chr(($t316 >> 16) & 255); $__astroCompiler_M[$t315 + 3] = chr(($t316 >> 24) & 255);
break 10;
} while (false);
$l8 = __f32(__fdiv((__f32((float)$l4)), (255.0)));
$t317 = C11697::f11697(__f32($l8 * (100.0)));
$l10 = __f32(__fdiv($t317, (100.0)));
$t318 = C11697::f11697(__f32($l10 * (255.0)));
$l7 = __fmin((__fmax($t318, (0.0))), (255.0));
$l1 = (int)(($l7 != $l7));
do {
do {
$l7 = __fmin((__fmax($l7, (0.0))), (255.0));
$t319 = ((((int)(($l7 < (4294967296.0)))) & ((int)(($l7 >= (0.0))))) === 0);
if ($t319) { break 1; }
$l5 = __trunc_u32($l7);
break 2;
} while (false);
$l5 = 0;
} while (false);
do {
$t320 = ((($l1) ? 0 : $l5) === $l4);
if ($t320) { break 1; }
$t321 = C11697::f11697(__f32($l8 * (1000.0)));
$l10 = __f32(__fdiv($t321, (1000.0)));
} while (false);
$t322 = $l3 + 4; $t323 = $l10; if ($t322 < 0 || $t322 + 4 > $__astroCompiler_N) __oob($t322);
__stb($__astroCompiler_M, $t322, pack('g', $t323));
C7489::f7489(($l3 + 16) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF, $l2);
do {
do {
$t324 = $l3 + 16; if ($t324 < 0 || $t324 + 4 > $__astroCompiler_N) __oob($t324);
$l1 = unpack('V', $__astroCompiler_M, $t324)[1];
$t325 = ($l1 === 4294967294);
if ($t325) { break 1; }
$t326 = $l3 + 44; if ($t326 < 0 || $t326 + 4 > $__astroCompiler_N) __oob($t326);
$t327 = $l0 + 28; $t328 = unpack('V', $__astroCompiler_M, $t326)[1]; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$__astroCompiler_M[$t327] = chr($t328 & 255); $__astroCompiler_M[$t327 + 1] = chr(($t328 >> 8) & 255); $__astroCompiler_M[$t327 + 2] = chr(($t328 >> 16) & 255); $__astroCompiler_M[$t327 + 3] = chr(($t328 >> 24) & 255);
$t329 = $l3 + 36; if ($t329 < 0 || $t329 + 8 > $__astroCompiler_N) __oob($t329);
$t330 = $l0 + 20; $t331 = unpack('P', $__astroCompiler_M, $t329)[1]; if ($t330 < 0 || $t330 + 8 > $__astroCompiler_N) __oob($t330);
__st64($__astroCompiler_M, $t330, $t331);
$t332 = $l3 + 28; if ($t332 < 0 || $t332 + 8 > $__astroCompiler_N) __oob($t332);
$t333 = $l0 + 12; $t334 = unpack('P', $__astroCompiler_M, $t332)[1]; if ($t333 < 0 || $t333 + 8 > $__astroCompiler_N) __oob($t333);
__st64($__astroCompiler_M, $t333, $t334);
$t335 = $l3 + 20; if ($t335 < 0 || $t335 + 8 > $__astroCompiler_N) __oob($t335);
$t336 = $l0 + 4; $t337 = unpack('P', $__astroCompiler_M, $t335)[1]; if ($t336 < 0 || $t336 + 8 > $__astroCompiler_N) __oob($t336);
__st64($__astroCompiler_M, $t336, $t337);
break 2;
} while (false);
C7486::f7486(($l3 + 16) & 0xFFFFFFFF, $l2, 41);
do {
$t338 = $l3 + 16; if ($t338 < 0 || $t338 + 4 > $__astroCompiler_N) __oob($t338);
$l1 = unpack('V', $__astroCompiler_M, $t338)[1];
$t339 = ($l1 === 4294967294);
if ($t339) { break 1; }
$t340 = $l3 + 44; if ($t340 < 0 || $t340 + 4 > $__astroCompiler_N) __oob($t340);
$t341 = $l0 + 28; $t342 = unpack('V', $__astroCompiler_M, $t340)[1]; if ($t341 < 0 || $t341 + 4 > $__astroCompiler_N) __oob($t341);
$__astroCompiler_M[$t341] = chr($t342 & 255); $__astroCompiler_M[$t341 + 1] = chr(($t342 >> 8) & 255); $__astroCompiler_M[$t341 + 2] = chr(($t342 >> 16) & 255); $__astroCompiler_M[$t341 + 3] = chr(($t342 >> 24) & 255);
$t343 = $l3 + 36; if ($t343 < 0 || $t343 + 8 > $__astroCompiler_N) __oob($t343);
$t344 = $l0 + 20; $t345 = unpack('P', $__astroCompiler_M, $t343)[1]; if ($t344 < 0 || $t344 + 8 > $__astroCompiler_N) __oob($t344);
__st64($__astroCompiler_M, $t344, $t345);
$t346 = $l3 + 28; if ($t346 < 0 || $t346 + 8 > $__astroCompiler_N) __oob($t346);
$t347 = $l0 + 12; $t348 = unpack('P', $__astroCompiler_M, $t346)[1]; if ($t347 < 0 || $t347 + 8 > $__astroCompiler_N) __oob($t347);
__st64($__astroCompiler_M, $t347, $t348);
$t349 = $l3 + 20; if ($t349 < 0 || $t349 + 8 > $__astroCompiler_N) __oob($t349);
$t350 = $l0 + 4; $t351 = unpack('P', $__astroCompiler_M, $t349)[1]; if ($t350 < 0 || $t350 + 8 > $__astroCompiler_N) __oob($t350);
__st64($__astroCompiler_M, $t350, $t351);
break 2;
} while (false);
$l1 = 4294967294;
} while (false);
$t352 = $l0; $t353 = $l1; if ($t352 < 0 || $t352 + 4 > $__astroCompiler_N) __oob($t352);
$__astroCompiler_M[$t352] = chr($t353 & 255); $__astroCompiler_M[$t352 + 1] = chr(($t353 >> 8) & 255); $__astroCompiler_M[$t352 + 2] = chr(($t353 >> 16) & 255); $__astroCompiler_M[$t352 + 3] = chr(($t353 >> 24) & 255);
break 9;
} while (false);
$t354 = $l1 + 8; if ($t354 < 0 || $t354 + 4 > $__astroCompiler_N) __oob($t354);
$t355 = $l1 + 12; if ($t355 < 0 || $t355 + 4 > $__astroCompiler_N) __oob($t355);
$t356 = $l1 + 16; if ($t356 < 0 || $t356 + 4 > $__astroCompiler_N) __oob($t356);
C10020::f10020($l0, 1207799, 3, __f32(__fdiv($l7, (100.0))), unpack('g', $__astroCompiler_M, $t354)[1], unpack('g', $__astroCompiler_M, $t355)[1], unpack('g', $__astroCompiler_M, $t356)[1], $l2);
break 8;
} while (false);
$t357 = $l1 + 8; if ($t357 < 0 || $t357 + 4 > $__astroCompiler_N) __oob($t357);
$t358 = $l1 + 12; if ($t358 < 0 || $t358 + 4 > $__astroCompiler_N) __oob($t358);
$t359 = $l1 + 16; if ($t359 < 0 || $t359 + 4 > $__astroCompiler_N) __oob($t359);
C10020::f10020($l0, 1207802, 3, __f32(__fdiv($l7, (100.0))), unpack('g', $__astroCompiler_M, $t357)[1], unpack('g', $__astroCompiler_M, $t358)[1], unpack('g', $__astroCompiler_M, $t359)[1], $l2);
break 7;
} while (false);
$t360 = $l1 + 8; if ($t360 < 0 || $t360 + 4 > $__astroCompiler_N) __oob($t360);
$t361 = $l1 + 12; if ($t361 < 0 || $t361 + 4 > $__astroCompiler_N) __oob($t361);
$t362 = $l1 + 16; if ($t362 < 0 || $t362 + 4 > $__astroCompiler_N) __oob($t362);
C10020::f10020($l0, 1207805, 5, $l7, unpack('g', $__astroCompiler_M, $t360)[1], unpack('g', $__astroCompiler_M, $t361)[1], unpack('g', $__astroCompiler_M, $t362)[1], $l2);
break 6;
} while (false);
$t363 = $l1 + 8; if ($t363 < 0 || $t363 + 4 > $__astroCompiler_N) __oob($t363);
$t364 = $l1 + 12; if ($t364 < 0 || $t364 + 4 > $__astroCompiler_N) __oob($t364);
$t365 = $l1 + 16; if ($t365 < 0 || $t365 + 4 > $__astroCompiler_N) __oob($t365);
C10020::f10020($l0, 1207810, 5, $l7, unpack('g', $__astroCompiler_M, $t363)[1], unpack('g', $__astroCompiler_M, $t364)[1], unpack('g', $__astroCompiler_M, $t365)[1], $l2);
break 5;
} while (false);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t366 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 110, 1048576);
$t367 = $t366;
if ($t367) { break 1; }
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1204543, 11);
do {
$t368 = $l3 + 16; if ($t368 < 0 || $t368 + 4 > $__astroCompiler_N) __oob($t368);
$l5 = unpack('V', $__astroCompiler_M, $t368)[1];
$t369 = ($l5 === 4294967294);
if ($t369) { break 1; }
$t370 = $l3 + 44; if ($t370 < 0 || $t370 + 4 > $__astroCompiler_N) __oob($t370);
$t371 = $l0 + 28; $t372 = unpack('V', $__astroCompiler_M, $t370)[1]; if ($t371 < 0 || $t371 + 4 > $__astroCompiler_N) __oob($t371);
$__astroCompiler_M[$t371] = chr($t372 & 255); $__astroCompiler_M[$t371 + 1] = chr(($t372 >> 8) & 255); $__astroCompiler_M[$t371 + 2] = chr(($t372 >> 16) & 255); $__astroCompiler_M[$t371 + 3] = chr(($t372 >> 24) & 255);
$t373 = $l3 + 36; if ($t373 < 0 || $t373 + 8 > $__astroCompiler_N) __oob($t373);
$t374 = $l0 + 20; $t375 = unpack('P', $__astroCompiler_M, $t373)[1]; if ($t374 < 0 || $t374 + 8 > $__astroCompiler_N) __oob($t374);
__st64($__astroCompiler_M, $t374, $t375);
$t376 = $l3 + 28; if ($t376 < 0 || $t376 + 8 > $__astroCompiler_N) __oob($t376);
$t377 = $l0 + 12; $t378 = unpack('P', $__astroCompiler_M, $t376)[1]; if ($t377 < 0 || $t377 + 8 > $__astroCompiler_N) __oob($t377);
__st64($__astroCompiler_M, $t377, $t378);
$t379 = $l3 + 20; if ($t379 < 0 || $t379 + 8 > $__astroCompiler_N) __oob($t379);
$t380 = $l0 + 4; $t381 = unpack('P', $__astroCompiler_M, $t379)[1]; if ($t380 < 0 || $t380 + 8 > $__astroCompiler_N) __oob($t380);
__st64($__astroCompiler_M, $t380, $t381);
$t382 = $l0; $t383 = $l5; if ($t382 < 0 || $t382 + 4 > $__astroCompiler_N) __oob($t382);
$__astroCompiler_M[$t382] = chr($t383 & 255); $__astroCompiler_M[$t382 + 1] = chr(($t383 >> 8) & 255); $__astroCompiler_M[$t382 + 2] = chr(($t383 >> 16) & 255); $__astroCompiler_M[$t382 + 3] = chr(($t383 >> 24) & 255);
break 6;
} while (false);
C10159::f10159(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
do {
$t384 = $l3 + 16; if ($t384 < 0 || $t384 + 4 > $__astroCompiler_N) __oob($t384);
$l1 = unpack('V', $__astroCompiler_M, $t384)[1];
$t385 = ($l1 === 4294967294);
if ($t385) { break 1; }
$t386 = $l3 + 44; if ($t386 < 0 || $t386 + 4 > $__astroCompiler_N) __oob($t386);
$t387 = $l0 + 28; $t388 = unpack('V', $__astroCompiler_M, $t386)[1]; if ($t387 < 0 || $t387 + 4 > $__astroCompiler_N) __oob($t387);
$__astroCompiler_M[$t387] = chr($t388 & 255); $__astroCompiler_M[$t387 + 1] = chr(($t388 >> 8) & 255); $__astroCompiler_M[$t387 + 2] = chr(($t388 >> 16) & 255); $__astroCompiler_M[$t387 + 3] = chr(($t388 >> 24) & 255);
$t389 = $l3 + 36; if ($t389 < 0 || $t389 + 8 > $__astroCompiler_N) __oob($t389);
$t390 = $l0 + 20; $t391 = unpack('P', $__astroCompiler_M, $t389)[1]; if ($t390 < 0 || $t390 + 8 > $__astroCompiler_N) __oob($t390);
__st64($__astroCompiler_M, $t390, $t391);
$t392 = $l3 + 28; if ($t392 < 0 || $t392 + 8 > $__astroCompiler_N) __oob($t392);
$t393 = $l0 + 12; $t394 = unpack('P', $__astroCompiler_M, $t392)[1]; if ($t393 < 0 || $t393 + 8 > $__astroCompiler_N) __oob($t393);
__st64($__astroCompiler_M, $t393, $t394);
$t395 = $l3 + 20; if ($t395 < 0 || $t395 + 8 > $__astroCompiler_N) __oob($t395);
$t396 = $l0 + 4; $t397 = unpack('P', $__astroCompiler_M, $t395)[1]; if ($t396 < 0 || $t396 + 8 > $__astroCompiler_N) __oob($t396);
__st64($__astroCompiler_M, $t396, $t397);
$t398 = $l0; $t399 = $l1; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$__astroCompiler_M[$t398] = chr($t399 & 255); $__astroCompiler_M[$t398 + 1] = chr(($t399 >> 8) & 255); $__astroCompiler_M[$t398 + 2] = chr(($t399 >> 16) & 255); $__astroCompiler_M[$t398 + 3] = chr(($t399 >> 24) & 255);
break 6;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t400 = $l3 + 16; if ($t400 < 0 || $t400 + 4 > $__astroCompiler_N) __oob($t400);
$l1 = unpack('V', $__astroCompiler_M, $t400)[1];
$t401 = ($l1 === 4294967294);
if ($t401) { break 1; }
$t402 = $l3 + 44; if ($t402 < 0 || $t402 + 4 > $__astroCompiler_N) __oob($t402);
$t403 = $l0 + 28; $t404 = unpack('V', $__astroCompiler_M, $t402)[1]; if ($t403 < 0 || $t403 + 4 > $__astroCompiler_N) __oob($t403);
$__astroCompiler_M[$t403] = chr($t404 & 255); $__astroCompiler_M[$t403 + 1] = chr(($t404 >> 8) & 255); $__astroCompiler_M[$t403 + 2] = chr(($t404 >> 16) & 255); $__astroCompiler_M[$t403 + 3] = chr(($t404 >> 24) & 255);
$t405 = $l3 + 36; if ($t405 < 0 || $t405 + 8 > $__astroCompiler_N) __oob($t405);
$t406 = $l0 + 20; $t407 = unpack('P', $__astroCompiler_M, $t405)[1]; if ($t406 < 0 || $t406 + 8 > $__astroCompiler_N) __oob($t406);
__st64($__astroCompiler_M, $t406, $t407);
$t408 = $l3 + 28; if ($t408 < 0 || $t408 + 8 > $__astroCompiler_N) __oob($t408);
$t409 = $l0 + 12; $t410 = unpack('P', $__astroCompiler_M, $t408)[1]; if ($t409 < 0 || $t409 + 8 > $__astroCompiler_N) __oob($t409);
__st64($__astroCompiler_M, $t409, $t410);
$t411 = $l3 + 20; if ($t411 < 0 || $t411 + 8 > $__astroCompiler_N) __oob($t411);
$t412 = $l0 + 4; $t413 = unpack('P', $__astroCompiler_M, $t411)[1]; if ($t412 < 0 || $t412 + 8 > $__astroCompiler_N) __oob($t412);
__st64($__astroCompiler_M, $t412, $t413);
$t414 = $l0; $t415 = $l1; if ($t414 < 0 || $t414 + 4 > $__astroCompiler_N) __oob($t414);
$__astroCompiler_M[$t414] = chr($t415 & 255); $__astroCompiler_M[$t414 + 1] = chr(($t415 >> 8) & 255); $__astroCompiler_M[$t414 + 2] = chr(($t415 >> 16) & 255); $__astroCompiler_M[$t414 + 3] = chr(($t415 >> 24) & 255);
break 6;
} while (false);
C10159::f10159(($l3 + 16) & 0xFFFFFFFF, $l4, $l2);
do {
$t416 = $l3 + 16; if ($t416 < 0 || $t416 + 4 > $__astroCompiler_N) __oob($t416);
$l1 = unpack('V', $__astroCompiler_M, $t416)[1];
$t417 = ($l1 === 4294967294);
if ($t417) { break 1; }
$t418 = $l3 + 44; if ($t418 < 0 || $t418 + 4 > $__astroCompiler_N) __oob($t418);
$t419 = $l0 + 28; $t420 = unpack('V', $__astroCompiler_M, $t418)[1]; if ($t419 < 0 || $t419 + 4 > $__astroCompiler_N) __oob($t419);
$__astroCompiler_M[$t419] = chr($t420 & 255); $__astroCompiler_M[$t419 + 1] = chr(($t420 >> 8) & 255); $__astroCompiler_M[$t419 + 2] = chr(($t420 >> 16) & 255); $__astroCompiler_M[$t419 + 3] = chr(($t420 >> 24) & 255);
$t421 = $l3 + 36; if ($t421 < 0 || $t421 + 8 > $__astroCompiler_N) __oob($t421);
$t422 = $l0 + 20; $t423 = unpack('P', $__astroCompiler_M, $t421)[1]; if ($t422 < 0 || $t422 + 8 > $__astroCompiler_N) __oob($t422);
__st64($__astroCompiler_M, $t422, $t423);
$t424 = $l3 + 28; if ($t424 < 0 || $t424 + 8 > $__astroCompiler_N) __oob($t424);
$t425 = $l0 + 12; $t426 = unpack('P', $__astroCompiler_M, $t424)[1]; if ($t425 < 0 || $t425 + 8 > $__astroCompiler_N) __oob($t425);
__st64($__astroCompiler_M, $t425, $t426);
$t427 = $l3 + 20; if ($t427 < 0 || $t427 + 8 > $__astroCompiler_N) __oob($t427);
$t428 = $l0 + 4; $t429 = unpack('P', $__astroCompiler_M, $t427)[1]; if ($t428 < 0 || $t428 + 8 > $__astroCompiler_N) __oob($t428);
__st64($__astroCompiler_M, $t428, $t429);
$t430 = $l0; $t431 = $l1; if ($t430 < 0 || $t430 + 4 > $__astroCompiler_N) __oob($t430);
$__astroCompiler_M[$t430] = chr($t431 & 255); $__astroCompiler_M[$t430 + 1] = chr(($t431 >> 8) & 255); $__astroCompiler_M[$t430 + 2] = chr(($t431 >> 16) & 255); $__astroCompiler_M[$t430 + 3] = chr(($t431 >> 24) & 255);
break 6;
} while (false);
C7486::f7486($l0, $l2, 41);
break 5;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1204554, 24);
do {
$t432 = $l3 + 16; if ($t432 < 0 || $t432 + 4 > $__astroCompiler_N) __oob($t432);
$l5 = unpack('V', $__astroCompiler_M, $t432)[1];
$t433 = ($l5 === 4294967294);
if ($t433) { break 1; }
$t434 = $l3 + 44; if ($t434 < 0 || $t434 + 4 > $__astroCompiler_N) __oob($t434);
$t435 = $l0 + 28; $t436 = unpack('V', $__astroCompiler_M, $t434)[1]; if ($t435 < 0 || $t435 + 4 > $__astroCompiler_N) __oob($t435);
$__astroCompiler_M[$t435] = chr($t436 & 255); $__astroCompiler_M[$t435 + 1] = chr(($t436 >> 8) & 255); $__astroCompiler_M[$t435 + 2] = chr(($t436 >> 16) & 255); $__astroCompiler_M[$t435 + 3] = chr(($t436 >> 24) & 255);
$t437 = $l3 + 36; if ($t437 < 0 || $t437 + 8 > $__astroCompiler_N) __oob($t437);
$t438 = $l0 + 20; $t439 = unpack('P', $__astroCompiler_M, $t437)[1]; if ($t438 < 0 || $t438 + 8 > $__astroCompiler_N) __oob($t438);
__st64($__astroCompiler_M, $t438, $t439);
$t440 = $l3 + 28; if ($t440 < 0 || $t440 + 8 > $__astroCompiler_N) __oob($t440);
$t441 = $l0 + 12; $t442 = unpack('P', $__astroCompiler_M, $t440)[1]; if ($t441 < 0 || $t441 + 8 > $__astroCompiler_N) __oob($t441);
__st64($__astroCompiler_M, $t441, $t442);
$t443 = $l3 + 20; if ($t443 < 0 || $t443 + 8 > $__astroCompiler_N) __oob($t443);
$t444 = $l0 + 4; $t445 = unpack('P', $__astroCompiler_M, $t443)[1]; if ($t444 < 0 || $t444 + 8 > $__astroCompiler_N) __oob($t444);
__st64($__astroCompiler_M, $t444, $t445);
$t446 = $l0; $t447 = $l5; if ($t446 < 0 || $t446 + 4 > $__astroCompiler_N) __oob($t446);
$__astroCompiler_M[$t446] = chr($t447 & 255); $__astroCompiler_M[$t446 + 1] = chr(($t447 >> 8) & 255); $__astroCompiler_M[$t446 + 2] = chr(($t447 >> 16) & 255); $__astroCompiler_M[$t446 + 3] = chr(($t447 >> 24) & 255);
break 5;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t448 = $l3 + 16; if ($t448 < 0 || $t448 + 4 > $__astroCompiler_N) __oob($t448);
$l5 = unpack('V', $__astroCompiler_M, $t448)[1];
$t449 = ($l5 === 4294967294);
if ($t449) { break 1; }
$t450 = $l3 + 44; if ($t450 < 0 || $t450 + 4 > $__astroCompiler_N) __oob($t450);
$t451 = $l0 + 28; $t452 = unpack('V', $__astroCompiler_M, $t450)[1]; if ($t451 < 0 || $t451 + 4 > $__astroCompiler_N) __oob($t451);
$__astroCompiler_M[$t451] = chr($t452 & 255); $__astroCompiler_M[$t451 + 1] = chr(($t452 >> 8) & 255); $__astroCompiler_M[$t451 + 2] = chr(($t452 >> 16) & 255); $__astroCompiler_M[$t451 + 3] = chr(($t452 >> 24) & 255);
$t453 = $l3 + 36; if ($t453 < 0 || $t453 + 8 > $__astroCompiler_N) __oob($t453);
$t454 = $l0 + 20; $t455 = unpack('P', $__astroCompiler_M, $t453)[1]; if ($t454 < 0 || $t454 + 8 > $__astroCompiler_N) __oob($t454);
__st64($__astroCompiler_M, $t454, $t455);
$t456 = $l3 + 28; if ($t456 < 0 || $t456 + 8 > $__astroCompiler_N) __oob($t456);
$t457 = $l0 + 12; $t458 = unpack('P', $__astroCompiler_M, $t456)[1]; if ($t457 < 0 || $t457 + 8 > $__astroCompiler_N) __oob($t457);
__st64($__astroCompiler_M, $t457, $t458);
$t459 = $l3 + 20; if ($t459 < 0 || $t459 + 8 > $__astroCompiler_N) __oob($t459);
$t460 = $l0 + 4; $t461 = unpack('P', $__astroCompiler_M, $t459)[1]; if ($t460 < 0 || $t460 + 8 > $__astroCompiler_N) __oob($t460);
__st64($__astroCompiler_M, $t460, $t461);
$t462 = $l0; $t463 = $l5; if ($t462 < 0 || $t462 + 4 > $__astroCompiler_N) __oob($t462);
$__astroCompiler_M[$t462] = chr($t463 & 255); $__astroCompiler_M[$t462 + 1] = chr(($t463 >> 8) & 255); $__astroCompiler_M[$t462 + 2] = chr(($t463 >> 16) & 255); $__astroCompiler_M[$t462 + 3] = chr(($t463 >> 24) & 255);
break 5;
} while (false);
C10159::f10159(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
do {
$t464 = $l3 + 16; if ($t464 < 0 || $t464 + 4 > $__astroCompiler_N) __oob($t464);
$l1 = unpack('V', $__astroCompiler_M, $t464)[1];
$t465 = ($l1 === 4294967294);
if ($t465) { break 1; }
$t466 = $l3 + 44; if ($t466 < 0 || $t466 + 4 > $__astroCompiler_N) __oob($t466);
$t467 = $l0 + 28; $t468 = unpack('V', $__astroCompiler_M, $t466)[1]; if ($t467 < 0 || $t467 + 4 > $__astroCompiler_N) __oob($t467);
$__astroCompiler_M[$t467] = chr($t468 & 255); $__astroCompiler_M[$t467 + 1] = chr(($t468 >> 8) & 255); $__astroCompiler_M[$t467 + 2] = chr(($t468 >> 16) & 255); $__astroCompiler_M[$t467 + 3] = chr(($t468 >> 24) & 255);
$t469 = $l3 + 36; if ($t469 < 0 || $t469 + 8 > $__astroCompiler_N) __oob($t469);
$t470 = $l0 + 20; $t471 = unpack('P', $__astroCompiler_M, $t469)[1]; if ($t470 < 0 || $t470 + 8 > $__astroCompiler_N) __oob($t470);
__st64($__astroCompiler_M, $t470, $t471);
$t472 = $l3 + 28; if ($t472 < 0 || $t472 + 8 > $__astroCompiler_N) __oob($t472);
$t473 = $l0 + 12; $t474 = unpack('P', $__astroCompiler_M, $t472)[1]; if ($t473 < 0 || $t473 + 8 > $__astroCompiler_N) __oob($t473);
__st64($__astroCompiler_M, $t473, $t474);
$t475 = $l3 + 20; if ($t475 < 0 || $t475 + 8 > $__astroCompiler_N) __oob($t475);
$t476 = $l0 + 4; $t477 = unpack('P', $__astroCompiler_M, $t475)[1]; if ($t476 < 0 || $t476 + 8 > $__astroCompiler_N) __oob($t476);
__st64($__astroCompiler_M, $t476, $t477);
$t478 = $l0; $t479 = $l1; if ($t478 < 0 || $t478 + 4 > $__astroCompiler_N) __oob($t478);
$__astroCompiler_M[$t478] = chr($t479 & 255); $__astroCompiler_M[$t478 + 1] = chr(($t479 >> 8) & 255); $__astroCompiler_M[$t478 + 2] = chr(($t479 >> 16) & 255); $__astroCompiler_M[$t478 + 3] = chr(($t479 >> 24) & 255);
break 5;
} while (false);
C7486::f7486(($l3 + 16) & 0xFFFFFFFF, $l2, 41);
do {
$t480 = $l3 + 16; if ($t480 < 0 || $t480 + 4 > $__astroCompiler_N) __oob($t480);
$l1 = unpack('V', $__astroCompiler_M, $t480)[1];
$t481 = ($l1 === 4294967294);
if ($t481) { break 1; }
$t482 = $l3 + 44; if ($t482 < 0 || $t482 + 4 > $__astroCompiler_N) __oob($t482);
$t483 = $l0 + 28; $t484 = unpack('V', $__astroCompiler_M, $t482)[1]; if ($t483 < 0 || $t483 + 4 > $__astroCompiler_N) __oob($t483);
$__astroCompiler_M[$t483] = chr($t484 & 255); $__astroCompiler_M[$t483 + 1] = chr(($t484 >> 8) & 255); $__astroCompiler_M[$t483 + 2] = chr(($t484 >> 16) & 255); $__astroCompiler_M[$t483 + 3] = chr(($t484 >> 24) & 255);
$t485 = $l3 + 36; if ($t485 < 0 || $t485 + 8 > $__astroCompiler_N) __oob($t485);
$t486 = $l0 + 20; $t487 = unpack('P', $__astroCompiler_M, $t485)[1]; if ($t486 < 0 || $t486 + 8 > $__astroCompiler_N) __oob($t486);
__st64($__astroCompiler_M, $t486, $t487);
$t488 = $l3 + 28; if ($t488 < 0 || $t488 + 8 > $__astroCompiler_N) __oob($t488);
$t489 = $l0 + 12; $t490 = unpack('P', $__astroCompiler_M, $t488)[1]; if ($t489 < 0 || $t489 + 8 > $__astroCompiler_N) __oob($t489);
__st64($__astroCompiler_M, $t489, $t490);
$t491 = $l3 + 20; if ($t491 < 0 || $t491 + 8 > $__astroCompiler_N) __oob($t491);
$t492 = $l0 + 4; $t493 = unpack('P', $__astroCompiler_M, $t491)[1]; if ($t492 < 0 || $t492 + 8 > $__astroCompiler_N) __oob($t492);
__st64($__astroCompiler_M, $t492, $t493);
$t494 = $l0; $t495 = $l1; if ($t494 < 0 || $t494 + 4 > $__astroCompiler_N) __oob($t494);
$__astroCompiler_M[$t494] = chr($t495 & 255); $__astroCompiler_M[$t494 + 1] = chr(($t495 >> 8) & 255); $__astroCompiler_M[$t494 + 2] = chr(($t495 >> 16) & 255); $__astroCompiler_M[$t494 + 3] = chr(($t495 >> 24) & 255);
break 5;
} while (false);
C7427::f7427(($l3 + 16) & 0xFFFFFFFF, $l2);
do {
$t496 = $l3 + 16; if ($t496 < 0 || $t496 + 4 > $__astroCompiler_N) __oob($t496);
$l1 = unpack('V', $__astroCompiler_M, $t496)[1];
$t497 = ($l1 === 4294967294);
if ($t497) { break 1; }
$t498 = $l3 + 44; if ($t498 < 0 || $t498 + 4 > $__astroCompiler_N) __oob($t498);
$t499 = $l0 + 28; $t500 = unpack('V', $__astroCompiler_M, $t498)[1]; if ($t499 < 0 || $t499 + 4 > $__astroCompiler_N) __oob($t499);
$__astroCompiler_M[$t499] = chr($t500 & 255); $__astroCompiler_M[$t499 + 1] = chr(($t500 >> 8) & 255); $__astroCompiler_M[$t499 + 2] = chr(($t500 >> 16) & 255); $__astroCompiler_M[$t499 + 3] = chr(($t500 >> 24) & 255);
$t501 = $l3 + 36; if ($t501 < 0 || $t501 + 8 > $__astroCompiler_N) __oob($t501);
$t502 = $l0 + 20; $t503 = unpack('P', $__astroCompiler_M, $t501)[1]; if ($t502 < 0 || $t502 + 8 > $__astroCompiler_N) __oob($t502);
__st64($__astroCompiler_M, $t502, $t503);
$t504 = $l3 + 28; if ($t504 < 0 || $t504 + 8 > $__astroCompiler_N) __oob($t504);
$t505 = $l0 + 12; $t506 = unpack('P', $__astroCompiler_M, $t504)[1]; if ($t505 < 0 || $t505 + 8 > $__astroCompiler_N) __oob($t505);
__st64($__astroCompiler_M, $t505, $t506);
$t507 = $l3 + 20; if ($t507 < 0 || $t507 + 8 > $__astroCompiler_N) __oob($t507);
$t508 = $l0 + 4; $t509 = unpack('P', $__astroCompiler_M, $t507)[1]; if ($t508 < 0 || $t508 + 8 > $__astroCompiler_N) __oob($t508);
__st64($__astroCompiler_M, $t508, $t509);
$t510 = $l0; $t511 = $l1; if ($t510 < 0 || $t510 + 4 > $__astroCompiler_N) __oob($t510);
$__astroCompiler_M[$t510] = chr($t511 & 255); $__astroCompiler_M[$t510 + 1] = chr(($t511 >> 8) & 255); $__astroCompiler_M[$t510 + 2] = chr(($t511 >> 16) & 255); $__astroCompiler_M[$t510 + 3] = chr(($t511 >> 24) & 255);
break 5;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1204578, 23);
do {
$t512 = $l3 + 16; if ($t512 < 0 || $t512 + 4 > $__astroCompiler_N) __oob($t512);
$l1 = unpack('V', $__astroCompiler_M, $t512)[1];
$t513 = ($l1 === 4294967294);
if ($t513) { break 1; }
$t514 = $l3 + 44; if ($t514 < 0 || $t514 + 4 > $__astroCompiler_N) __oob($t514);
$t515 = $l0 + 28; $t516 = unpack('V', $__astroCompiler_M, $t514)[1]; if ($t515 < 0 || $t515 + 4 > $__astroCompiler_N) __oob($t515);
$__astroCompiler_M[$t515] = chr($t516 & 255); $__astroCompiler_M[$t515 + 1] = chr(($t516 >> 8) & 255); $__astroCompiler_M[$t515 + 2] = chr(($t516 >> 16) & 255); $__astroCompiler_M[$t515 + 3] = chr(($t516 >> 24) & 255);
$t517 = $l3 + 36; if ($t517 < 0 || $t517 + 8 > $__astroCompiler_N) __oob($t517);
$t518 = $l0 + 20; $t519 = unpack('P', $__astroCompiler_M, $t517)[1]; if ($t518 < 0 || $t518 + 8 > $__astroCompiler_N) __oob($t518);
__st64($__astroCompiler_M, $t518, $t519);
$t520 = $l3 + 28; if ($t520 < 0 || $t520 + 8 > $__astroCompiler_N) __oob($t520);
$t521 = $l0 + 12; $t522 = unpack('P', $__astroCompiler_M, $t520)[1]; if ($t521 < 0 || $t521 + 8 > $__astroCompiler_N) __oob($t521);
__st64($__astroCompiler_M, $t521, $t522);
$t523 = $l3 + 20; if ($t523 < 0 || $t523 + 8 > $__astroCompiler_N) __oob($t523);
$t524 = $l0 + 4; $t525 = unpack('P', $__astroCompiler_M, $t523)[1]; if ($t524 < 0 || $t524 + 8 > $__astroCompiler_N) __oob($t524);
__st64($__astroCompiler_M, $t524, $t525);
$t526 = $l0; $t527 = $l1; if ($t526 < 0 || $t526 + 4 > $__astroCompiler_N) __oob($t526);
$__astroCompiler_M[$t526] = chr($t527 & 255); $__astroCompiler_M[$t526 + 1] = chr(($t527 >> 8) & 255); $__astroCompiler_M[$t526 + 2] = chr(($t527 >> 16) & 255); $__astroCompiler_M[$t526 + 3] = chr(($t527 >> 24) & 255);
break 5;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t528 = $l3 + 16; if ($t528 < 0 || $t528 + 4 > $__astroCompiler_N) __oob($t528);
$l1 = unpack('V', $__astroCompiler_M, $t528)[1];
$t529 = ($l1 === 4294967294);
if ($t529) { break 1; }
$t530 = $l3 + 44; if ($t530 < 0 || $t530 + 4 > $__astroCompiler_N) __oob($t530);
$t531 = $l0 + 28; $t532 = unpack('V', $__astroCompiler_M, $t530)[1]; if ($t531 < 0 || $t531 + 4 > $__astroCompiler_N) __oob($t531);
$__astroCompiler_M[$t531] = chr($t532 & 255); $__astroCompiler_M[$t531 + 1] = chr(($t532 >> 8) & 255); $__astroCompiler_M[$t531 + 2] = chr(($t532 >> 16) & 255); $__astroCompiler_M[$t531 + 3] = chr(($t532 >> 24) & 255);
$t533 = $l3 + 36; if ($t533 < 0 || $t533 + 8 > $__astroCompiler_N) __oob($t533);
$t534 = $l0 + 20; $t535 = unpack('P', $__astroCompiler_M, $t533)[1]; if ($t534 < 0 || $t534 + 8 > $__astroCompiler_N) __oob($t534);
__st64($__astroCompiler_M, $t534, $t535);
$t536 = $l3 + 28; if ($t536 < 0 || $t536 + 8 > $__astroCompiler_N) __oob($t536);
$t537 = $l0 + 12; $t538 = unpack('P', $__astroCompiler_M, $t536)[1]; if ($t537 < 0 || $t537 + 8 > $__astroCompiler_N) __oob($t537);
__st64($__astroCompiler_M, $t537, $t538);
$t539 = $l3 + 20; if ($t539 < 0 || $t539 + 8 > $__astroCompiler_N) __oob($t539);
$t540 = $l0 + 4; $t541 = unpack('P', $__astroCompiler_M, $t539)[1]; if ($t540 < 0 || $t540 + 8 > $__astroCompiler_N) __oob($t540);
__st64($__astroCompiler_M, $t540, $t541);
$t542 = $l0; $t543 = $l1; if ($t542 < 0 || $t542 + 4 > $__astroCompiler_N) __oob($t542);
$__astroCompiler_M[$t542] = chr($t543 & 255); $__astroCompiler_M[$t542 + 1] = chr(($t543 >> 8) & 255); $__astroCompiler_M[$t542 + 2] = chr(($t543 >> 16) & 255); $__astroCompiler_M[$t542 + 3] = chr(($t543 >> 24) & 255);
break 5;
} while (false);
C10159::f10159(($l3 + 16) & 0xFFFFFFFF, $l4, $l2);
do {
$t544 = $l3 + 16; if ($t544 < 0 || $t544 + 4 > $__astroCompiler_N) __oob($t544);
$l1 = unpack('V', $__astroCompiler_M, $t544)[1];
$t545 = ($l1 === 4294967294);
if ($t545) { break 1; }
$t546 = $l3 + 44; if ($t546 < 0 || $t546 + 4 > $__astroCompiler_N) __oob($t546);
$t547 = $l0 + 28; $t548 = unpack('V', $__astroCompiler_M, $t546)[1]; if ($t547 < 0 || $t547 + 4 > $__astroCompiler_N) __oob($t547);
$__astroCompiler_M[$t547] = chr($t548 & 255); $__astroCompiler_M[$t547 + 1] = chr(($t548 >> 8) & 255); $__astroCompiler_M[$t547 + 2] = chr(($t548 >> 16) & 255); $__astroCompiler_M[$t547 + 3] = chr(($t548 >> 24) & 255);
$t549 = $l3 + 36; if ($t549 < 0 || $t549 + 8 > $__astroCompiler_N) __oob($t549);
$t550 = $l0 + 20; $t551 = unpack('P', $__astroCompiler_M, $t549)[1]; if ($t550 < 0 || $t550 + 8 > $__astroCompiler_N) __oob($t550);
__st64($__astroCompiler_M, $t550, $t551);
$t552 = $l3 + 28; if ($t552 < 0 || $t552 + 8 > $__astroCompiler_N) __oob($t552);
$t553 = $l0 + 12; $t554 = unpack('P', $__astroCompiler_M, $t552)[1]; if ($t553 < 0 || $t553 + 8 > $__astroCompiler_N) __oob($t553);
__st64($__astroCompiler_M, $t553, $t554);
$t555 = $l3 + 20; if ($t555 < 0 || $t555 + 8 > $__astroCompiler_N) __oob($t555);
$t556 = $l0 + 4; $t557 = unpack('P', $__astroCompiler_M, $t555)[1]; if ($t556 < 0 || $t556 + 8 > $__astroCompiler_N) __oob($t556);
__st64($__astroCompiler_M, $t556, $t557);
$t558 = $l0; $t559 = $l1; if ($t558 < 0 || $t558 + 4 > $__astroCompiler_N) __oob($t558);
$__astroCompiler_M[$t558] = chr($t559 & 255); $__astroCompiler_M[$t558 + 1] = chr(($t559 >> 8) & 255); $__astroCompiler_M[$t558 + 2] = chr(($t559 >> 16) & 255); $__astroCompiler_M[$t558 + 3] = chr(($t559 >> 24) & 255);
break 5;
} while (false);
C7486::f7486($l0, $l2, 41);
break 4;
} while (false);
$t560 = $l1 + 2; if ($t560 < 0 || $t560 + 1 > $__astroCompiler_N) __oob($t560);
$t561 = $l1 + 3; if ($t561 < 0 || $t561 + 1 > $__astroCompiler_N) __oob($t561);
$l5 = (((ord($__astroCompiler_M[$t560])) << (8 & 31)) & 0xFFFFFFFF) | (ord($__astroCompiler_M[$t561]));
$t562 = $l1 + 1; if ($t562 < 0 || $t562 + 1 > $__astroCompiler_N) __oob($t562);
$l6 = ord($__astroCompiler_M[$t562]);
$l1 = $l5 | (($l6 << (16 & 31)) & 0xFFFFFFFF);
$t563 = $l3; $t564 = $l1; if ($t563 < 0 || $t563 + 4 > $__astroCompiler_N) __oob($t563);
$__astroCompiler_M[$t563] = chr($t564 & 255); $__astroCompiler_M[$t563 + 1] = chr(($t564 >> 8) & 255); $__astroCompiler_M[$t563 + 2] = chr(($t564 >> 16) & 255); $__astroCompiler_M[$t563 + 3] = chr(($t564 >> 24) & 255);
do {
do {
do {
do {
do {
$t565 = ($l1 === 128);
if ($t565) { break 1; }
$l4 = 5;
do {
$t566 = ($l1 !== 32768);
if ($t566) { break 1; }
$l1 = 1215828;
break 5;
} while (false);
do {
$t567 = ($l1 === 16777200);
if ($t567) { break 1; }
$t568 = ($l1 === 4915330);
if ($t568) { break 3; }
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
do {
$t569 = ($l1 === 8388608);
if ($t569) { break 1; }
$t570 = ($l1 === 8388736);
if ($t570) { break 2; }
$t571 = ($l1 === 8421376);
if ($t571) { break 3; }
$t572 = ($l1 === 8421504);
if ($t572) { break 4; }
$t573 = ($l1 === 10506797);
if ($t573) { break 5; }
$t574 = ($l1 === 10824234);
if ($t574) { break 6; }
$t575 = ($l1 === 12632256);
if ($t575) { break 7; }
$t576 = ($l1 === 13468991);
if ($t576) { break 8; }
$t577 = ($l1 === 13808780);
if ($t577) { break 9; }
$t578 = ($l1 === 14315734);
if ($t578) { break 10; }
$t579 = ($l1 === 14524637);
if ($t579) { break 11; }
$t580 = ($l1 === 15631086);
if ($t580) { break 12; }
$t581 = ($l1 === 15787660);
if ($t581) { break 13; }
$t582 = ($l1 === 15794175);
if ($t582) { break 14; }
$t583 = ($l1 === 16113331);
if ($t583) { break 15; }
$t584 = ($l1 === 16119260);
if ($t584) { break 16; }
$t585 = ($l1 === 16416882);
if ($t585) { break 17; }
$t586 = ($l1 === 16445670);
if ($t586) { break 18; }
$t587 = ($l1 === 16711680);
if ($t587) { break 19; }
$t588 = ($l1 === 16737095);
if ($t588) { break 20; }
$t589 = ($l1 === 16744272);
if ($t589) { break 21; }
$t590 = ($l1 === 16753920);
if ($t590) { break 22; }
$t591 = ($l1 === 16761035);
if ($t591) { break 23; }
$t592 = ($l1 === 16766720);
if ($t592) { break 24; }
$t593 = ($l1 === 16770244);
if ($t593) { break 25; }
$t594 = ($l1 === 16775930);
if ($t594) { break 26; }
$t595 = ($l1 !== 32896);
if ($t595) { break 32; }
$l1 = 1215833;
$l4 = 4;
break 31;
} while (false);
$l1 = 1215843;
break 29;
} while (false);
$l1 = 1215849;
break 28;
} while (false);
$l1 = 1215855;
break 28;
} while (false);
$l1 = 1215860;
$l4 = 4;
break 27;
} while (false);
$l1 = 1215864;
break 25;
} while (false);
$l1 = 1215870;
break 25;
} while (false);
$l1 = 1215875;
break 23;
} while (false);
$l1 = 1215881;
$l4 = 4;
break 23;
} while (false);
$l1 = 1198601;
$l4 = 3;
break 22;
} while (false);
$l1 = 1215885;
break 20;
} while (false);
$l1 = 1215891;
$l4 = 4;
break 20;
} while (false);
$l1 = 1215895;
break 18;
} while (false);
$l1 = 1215901;
break 18;
} while (false);
$l1 = 1215906;
break 17;
} while (false);
$l1 = 1215911;
break 16;
} while (false);
$l1 = 1215916;
break 15;
} while (false);
$l1 = 1215921;
break 13;
} while (false);
$l1 = 1215927;
break 13;
} while (false);
$l1 = 1215932;
$l4 = 3;
break 12;
} while (false);
$l1 = 1215935;
break 10;
} while (false);
$l1 = 1215941;
break 10;
} while (false);
$l1 = 1215946;
break 8;
} while (false);
$l1 = 1215952;
$l4 = 4;
break 8;
} while (false);
$l1 = 1215956;
$l4 = 4;
break 7;
} while (false);
$l1 = 1215960;
break 5;
} while (false);
$l1 = 1215966;
$l4 = 4;
break 5;
} while (false);
$l1 = 1215970;
break 4;
} while (false);
$l1 = 1215824;
$l4 = 4;
break 3;
} while (false);
$l1 = 1215837;
} while (false);
$l4 = 6;
} while (false);
C8874::f8874($l0, $l2, $l1, $l4);
break 4;
} while (false);
$l4 = (($l5 >> (4 & 31)) & 255) | ((($l6 << (4 & 31)) & 0xFFFFFFFF) & 3840);
$t596 = $l3 + 4; $t597 = $l4; if ($t596 < 0 || $t596 + 4 > $__astroCompiler_N) __oob($t596);
$__astroCompiler_M[$t596] = chr($t597 & 255); $__astroCompiler_M[$t596 + 1] = chr(($t597 >> 8) & 255); $__astroCompiler_M[$t596 + 2] = chr(($t597 >> 16) & 255); $__astroCompiler_M[$t596 + 3] = chr(($t597 >> 24) & 255);
do {
$t598 = C10242::f10242($l4);
$t599 = ($l1 === $t598);
if ($t599) { break 1; }
$t600 = $l3 + 20; $t601 = 109; if ($t600 < 0 || $t600 + 4 > $__astroCompiler_N) __oob($t600);
$__astroCompiler_M[$t600] = chr($t601 & 255); $__astroCompiler_M[$t600 + 1] = chr(($t601 >> 8) & 255); $__astroCompiler_M[$t600 + 2] = chr(($t601 >> 16) & 255); $__astroCompiler_M[$t600 + 3] = chr(($t601 >> 24) & 255);
$t602 = $l3 + 16; $t603 = $l3; if ($t602 < 0 || $t602 + 4 > $__astroCompiler_N) __oob($t602);
$__astroCompiler_M[$t602] = chr($t603 & 255); $__astroCompiler_M[$t602 + 1] = chr(($t603 >> 8) & 255); $__astroCompiler_M[$t602 + 2] = chr(($t603 >> 16) & 255); $__astroCompiler_M[$t602 + 3] = chr(($t603 >> 24) & 255);
$t604 = C9681::f9681($l2, 1207748, ($l3 + 16) & 0xFFFFFFFF);
$t605 = ($t604 === 0);
if ($t605) { break 2; }
$t606 = $l0 + 20; $t607 = 2147483648; if ($t606 < 0 || $t606 + 4 > $__astroCompiler_N) __oob($t606);
$__astroCompiler_M[$t606] = chr($t607 & 255); $__astroCompiler_M[$t606 + 1] = chr(($t607 >> 8) & 255); $__astroCompiler_M[$t606 + 2] = chr(($t607 >> 16) & 255); $__astroCompiler_M[$t606 + 3] = chr(($t607 >> 24) & 255);
$t608 = $l0; $t609 = 4294967295; if ($t608 < 0 || $t608 + 4 > $__astroCompiler_N) __oob($t608);
$__astroCompiler_M[$t608] = chr($t609 & 255); $__astroCompiler_M[$t608 + 1] = chr(($t609 >> 8) & 255); $__astroCompiler_M[$t608 + 2] = chr(($t609 >> 16) & 255); $__astroCompiler_M[$t608 + 3] = chr(($t609 >> 24) & 255);
break 4;
} while (false);
$t610 = $l3 + 20; $t611 = 109; if ($t610 < 0 || $t610 + 4 > $__astroCompiler_N) __oob($t610);
$__astroCompiler_M[$t610] = chr($t611 & 255); $__astroCompiler_M[$t610 + 1] = chr(($t611 >> 8) & 255); $__astroCompiler_M[$t610 + 2] = chr(($t611 >> 16) & 255); $__astroCompiler_M[$t610 + 3] = chr(($t611 >> 24) & 255);
$t612 = $l3 + 16; $t613 = ($l3 + 4) & 0xFFFFFFFF; if ($t612 < 0 || $t612 + 4 > $__astroCompiler_N) __oob($t612);
$__astroCompiler_M[$t612] = chr($t613 & 255); $__astroCompiler_M[$t612 + 1] = chr(($t613 >> 8) & 255); $__astroCompiler_M[$t612 + 2] = chr(($t613 >> 16) & 255); $__astroCompiler_M[$t612 + 3] = chr(($t613 >> 24) & 255);
$t614 = C9681::f9681($l2, 1207758, ($l3 + 16) & 0xFFFFFFFF);
$t615 = $t614;
if ($t615) { break 2; }
} while (false);
$t616 = $l0; $t617 = 4294967294; if ($t616 < 0 || $t616 + 4 > $__astroCompiler_N) __oob($t616);
$__astroCompiler_M[$t616] = chr($t617 & 255); $__astroCompiler_M[$t616 + 1] = chr(($t617 >> 8) & 255); $__astroCompiler_M[$t616 + 2] = chr(($t617 >> 16) & 255); $__astroCompiler_M[$t616 + 3] = chr(($t617 >> 24) & 255);
break 2;
} while (false);
$t618 = $l0 + 20; $t619 = 2147483648; if ($t618 < 0 || $t618 + 4 > $__astroCompiler_N) __oob($t618);
$__astroCompiler_M[$t618] = chr($t619 & 255); $__astroCompiler_M[$t618 + 1] = chr(($t619 >> 8) & 255); $__astroCompiler_M[$t618 + 2] = chr(($t619 >> 16) & 255); $__astroCompiler_M[$t618 + 3] = chr(($t619 >> 24) & 255);
$t620 = $l0; $t621 = 4294967295; if ($t620 < 0 || $t620 + 4 > $__astroCompiler_N) __oob($t620);
$__astroCompiler_M[$t620] = chr($t621 & 255); $__astroCompiler_M[$t620 + 1] = chr(($t621 >> 8) & 255); $__astroCompiler_M[$t620 + 2] = chr(($t621 >> 16) & 255); $__astroCompiler_M[$t620 + 3] = chr(($t621 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
