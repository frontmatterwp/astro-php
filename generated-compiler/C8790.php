<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8790 {
public static function f8790($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l1 + 12) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$l6 = ((__s32($l5) > __s32(50))) ? (($l5 + 4294967245) & 0xFFFFFFFF) : 2;
$t1 = $l6;
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } else { break 6; }
} while (false);
$t2 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = (__s32($l7) > __s32(50));
if ($t3) { break 5; }
$t4 = ($l7 === 4294967295);
if ($t4) { break 5; }
$t5 = $l1 + 20; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) === 0);
if ($t6) { break 5; }
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1206461, 5);
$t7 = $l3 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l5 === 4294967294);
if ($t8) { break 2; }
$t9 = $l3 + 44; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 28; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 36; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 20; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l3 + 28; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 12; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l3 + 20; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 4; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l0; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 7;
} while (false);
do {
$l7 = (int)(($l5 === 4294967295));
$t23 = $l7;
if ($t23) { break 1; }
$t24 = $l1 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((unpack('V', $__astroCompiler_M, $t24)[1]) === 52);
if ($t25) { break 3; }
} while (false);
$t26 = $l7;
if ($t26) { break 4; }
$t27 = $l1 + 8; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = (ord($__astroCompiler_M[$t27])) & 255;
if ($t28) { break 3; }
break 4;
} while (false);
C7413::f7413(($l3 + 16) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t29 = $l3 + 16; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = ($l1 === 4294967294);
if ($t30) { break 1; }
$t31 = $l3 + 44; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 28; $t33 = unpack('V', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 36; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 20; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l3 + 28; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 12; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l3 + 20; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 4; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l0; $t44 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 6;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1204328, 1);
$t45 = $l3 + 16; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l1 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = ($l1 === 4294967294);
if ($t46) { break 4; }
$t47 = $l3 + 44; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 28; $t49 = unpack('V', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 36; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 20; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l3 + 28; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 12; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l3 + 20; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 4; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l0; $t60 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
break 5;
} while (false);
$t61 = $l1 + 8; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = ((ord($__astroCompiler_M[$t61])) === 0);
if ($t62) { break 2; }
C10174::f10174(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
do {
$t63 = $l3 + 16; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l5 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = ($l5 === 4294967294);
if ($t64) { break 1; }
$t65 = $l3 + 44; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 28; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 36; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 20; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l3 + 28; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 12; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 20; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 4; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l0; $t78 = $l5; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
break 5;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1206466, 5);
do {
$t79 = $l3 + 16; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l5 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = ($l5 === 4294967294);
if ($t80) { break 1; }
$t81 = $l3 + 44; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 28; $t83 = unpack('V', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l3 + 36; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 20; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l3 + 28; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 12; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l3 + 20; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 4; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l0; $t94 = $l5; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
break 5;
} while (false);
C7413::f7413($l0, ($l1 + 16) & 0xFFFFFFFF, $l2);
break 4;
} while (false);
$t95 = C10175::f10175($l4);
$t96 = ($t95 === 0);
if ($t96) { break 1; }
C10174::f10174(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
do {
$t97 = $l3 + 16; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l1 = unpack('V', $__astroCompiler_M, $t97)[1];
$t98 = ($l1 === 4294967294);
if ($t98) { break 1; }
$t99 = $l3 + 44; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = $l0 + 28; $t101 = unpack('V', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l3 + 36; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l0 + 20; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l3 + 28; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l0 + 12; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l3 + 20; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 4; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l0; $t112 = $l1; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
break 4;
} while (false);
C8874::f8874($l0, $l2, 1206471, 7);
break 3;
} while (false);
do {
do {
do {
do {
do {
do {
$t113 = C10175::f10175($l1);
$l8 = $t113;
$t114 = ($l8 === 0);
if ($t114) { break 1; }
$t115 = C10175::f10175($l4);
$t116 = $t115;
if ($t116) { break 2; }
} while (false);
$t117 = $l6;
if ($t117 === 0) { break 5; } elseif ($t117 === 1) { break 3; } elseif ($t117 === 2) { break 2; } else { break 5; }
} while (false);
C10174::f10174($l0, $l1, $l2);
break 6;
} while (false);
$t118 = $l1 + 8; if ($t118 < 0 || $t118 + 1 > $__astroCompiler_N) __oob($t118);
$l7 = ord($__astroCompiler_M[$t118]);
do {
$l9 = (int)(($l5 === 4294967295));
$t119 = $l9;
if ($t119) { break 1; }
$t120 = (($l7 & 1) === 0);
if ($t120) { break 3; }
} while (false);
$t121 = ($l9 === 0);
if ($t121) { break 3; }
$t122 = C10175::f10175($l4);
$t123 = ($t122 === 0);
if ($t123) { break 3; }
$l1 = $l7 & 1;
$t124 = $l3 + 16; $t125 = ($l1) ? 49 : 0; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l3 + 20; $t127 = ($l1) ? (1.0) : (0.0); if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
__stb($__astroCompiler_M, $t126, pack('g', $t127));
C7413::f7413($l0, ($l3 + 16) & 0xFFFFFFFF, $l2);
C9022::f9022(($l3 + 16) & 0xFFFFFFFF);
break 5;
} while (false);
$t128 = C10175::f10175($l4);
$t129 = ($t128 === 0);
if ($t129) { break 2; }
C7413::f7413($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 4;
} while (false);
$t130 = C10175::f10175($l4);
$t131 = ($t130 === 0);
if ($t131) { break 1; }
C7413::f7413($l0, $l1, $l2);
break 3;
} while (false);
do {
$t132 = $l4; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l7 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = (__s32($l7) >= __s32(51));
if ($t133) { break 1; }
do {
do {
do {
$t134 = ($l7 === 4294967295);
if ($t134) { break 1; }
$t135 = ($l5 !== 51);
if ($t135) { break 4; }
$t136 = $l1 + 20; if ($t136 < 0 || $t136 + 1 > $__astroCompiler_N) __oob($t136);
$t137 = (ord($__astroCompiler_M[$t136])) & 1;
if ($t137) { break 2; }
break 4;
} while (false);
$t138 = $l8;
if ($t138) { break 4; }
$t139 = ($l5 !== 4294967295);
if ($t139) { break 3; }
$t140 = $l1 + 20; if ($t140 < 0 || $t140 + 1 > $__astroCompiler_N) __oob($t140);
$l5 = ord($__astroCompiler_M[$t140]);
$t141 = $l1 + 8; if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$l1 = ord($__astroCompiler_M[$t141]);
$t142 = $l3; $t143 = ($l1) ? 49 : 0; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l3 + 4; $t145 = ($l1) ? (1.0) : (0.0); if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
__stb($__astroCompiler_M, $t144, pack('g', $t145));
$t146 = $l3 + 8; $t147 = ($l5) ? 49 : 0; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l3 + 12; $t149 = ($l5) ? (1.0) : (0.0); if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
__stb($__astroCompiler_M, $t148, pack('g', $t149));
C7413::f7413(($l3 + 16) & 0xFFFFFFFF, $l3, $l2);
do {
do {
$t150 = $l3 + 16; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l1 = unpack('V', $__astroCompiler_M, $t150)[1];
$t151 = ($l1 === 4294967294);
if ($t151) { break 1; }
$t152 = $l3 + 44; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$t153 = $l0 + 28; $t154 = unpack('V', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l3 + 36; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 20; $t157 = unpack('P', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
$t158 = $l3 + 28; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
$t159 = $l0 + 12; $t160 = unpack('P', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
$t161 = $l3 + 20; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 4; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
break 2;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1204328, 1);
$t164 = $l3 + 16; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$l1 = unpack('V', $__astroCompiler_M, $t164)[1];
$t165 = ($l1 === 4294967294);
if ($t165) { break 3; }
$t166 = $l3 + 44; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$t167 = $l0 + 28; $t168 = unpack('V', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l3 + 36; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 20; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l3 + 28; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 12; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l3 + 20; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l0 + 4; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
} while (false);
$t178 = $l0; $t179 = $l1; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
C9022::f9022(($l3 + 8) & 0xFFFFFFFF);
C9022::f9022($l3);
break 5;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1206478, 7);
$t180 = $l3 + 16; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$l1 = unpack('V', $__astroCompiler_M, $t180)[1];
$t181 = ($l1 === 4294967294);
if ($t181) { break 3; }
$t182 = $l3 + 44; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$t183 = $l0 + 28; $t184 = unpack('V', $__astroCompiler_M, $t182)[1]; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l3 + 36; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
$t186 = $l0 + 20; $t187 = unpack('P', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
__st64($__astroCompiler_M, $t186, $t187);
$t188 = $l3 + 28; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
$t189 = $l0 + 12; $t190 = unpack('P', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__st64($__astroCompiler_M, $t189, $t190);
$t191 = $l3 + 20; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l0 + 4; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l0; $t195 = $l1; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
break 4;
} while (false);
C7413::f7413($l0, ($l3 + 8) & 0xFFFFFFFF, $l2);
C9022::f9022(($l3 + 8) & 0xFFFFFFFF);
C9022::f9022($l3);
break 3;
} while (false);
$t196 = $l3; $t197 = 0; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
__st64($__astroCompiler_M, $t196, $t197);
$t198 = $l3 + 8; $t199 = 4539628424389460017; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
__st64($__astroCompiler_M, $t198, $t199);
$l9 = ($l3 + 8) & 0xFFFFFFFF;
$l8 = $l9;
do {
do {
do {
do {
do {
$t200 = $l6;
if ($t200 === 0) { break 5; } elseif ($t200 === 1) { break 2; } elseif ($t200 === 2) { break 1; } else { break 5; }
} while (false);
$t201 = $l1 + 8; if ($t201 < 0 || $t201 + 1 > $__astroCompiler_N) __oob($t201);
$t202 = ((ord($__astroCompiler_M[$t201])) === 0);
if ($t202) { break 2; }
$l8 = 0;
break 4;
} while (false);
$l6 = ($l1 + 4) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = $l1;
$t203 = ($l5 !== 4294967295);
if ($t203) { break 1; }
$l8 = $l3;
break 2;
} while (false);
$t204 = C10176::f10176($l6);
$l8 = ($t204) ? $l3 : $l6;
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
$t205 = ((__s32($l7) > __s32(50))) ? (($l7 + 4294967245) & 0xFFFFFFFF) : 2;
if ($t205 === 0) { break 4; } elseif ($t205 === 1) { break 1; } elseif ($t205 === 2) { break 2; } else { break 4; }
} while (false);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
break 2;
} while (false);
$t206 = $l1 + 20; if ($t206 < 0 || $t206 + 1 > $__astroCompiler_N) __oob($t206);
$t207 = ord($__astroCompiler_M[$t206]);
if ($t207) { break 3; }
$l5 = $l4;
$t208 = ($l7 !== 4294967295);
if ($t208) { break 1; }
$l9 = $l3;
break 2;
} while (false);
$t209 = C10176::f10176($l5);
$l9 = ($t209) ? $l3 : $l5;
} while (false);
$t210 = ($l8 === 0);
if ($t210) { break 1; }
C7413::f7413(($l3 + 16) & 0xFFFFFFFF, $l8, $l2);
$t211 = $l3 + 16; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$l1 = unpack('V', $__astroCompiler_M, $t211)[1];
$t212 = ($l1 === 4294967294);
if ($t212) { break 2; }
$t213 = $l3 + 44; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$t214 = $l0 + 28; $t215 = unpack('V', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$__astroCompiler_M[$t214] = chr($t215 & 255); $__astroCompiler_M[$t214 + 1] = chr(($t215 >> 8) & 255); $__astroCompiler_M[$t214 + 2] = chr(($t215 >> 16) & 255); $__astroCompiler_M[$t214 + 3] = chr(($t215 >> 24) & 255);
$t216 = $l3 + 36; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
$t217 = $l0 + 20; $t218 = unpack('P', $__astroCompiler_M, $t216)[1]; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
__st64($__astroCompiler_M, $t217, $t218);
$t219 = $l3 + 28; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
$t220 = $l0 + 12; $t221 = unpack('P', $__astroCompiler_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
__st64($__astroCompiler_M, $t220, $t221);
$t222 = $l3 + 20; if ($t222 < 0 || $t222 + 8 > $__astroCompiler_N) __oob($t222);
$t223 = $l0 + 4; $t224 = unpack('P', $__astroCompiler_M, $t222)[1]; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
__st64($__astroCompiler_M, $t223, $t224);
break 5;
} while (false);
C10174::f10174(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$t225 = $l3 + 16; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$l1 = unpack('V', $__astroCompiler_M, $t225)[1];
$t226 = ($l1 === 4294967294);
if ($t226) { break 2; }
$t227 = $l3 + 44; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$t228 = $l0 + 28; $t229 = unpack('V', $__astroCompiler_M, $t227)[1]; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$__astroCompiler_M[$t228] = chr($t229 & 255); $__astroCompiler_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroCompiler_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroCompiler_M[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l3 + 36; if ($t230 < 0 || $t230 + 8 > $__astroCompiler_N) __oob($t230);
$t231 = $l0 + 20; $t232 = unpack('P', $__astroCompiler_M, $t230)[1]; if ($t231 < 0 || $t231 + 8 > $__astroCompiler_N) __oob($t231);
__st64($__astroCompiler_M, $t231, $t232);
$t233 = $l3 + 28; if ($t233 < 0 || $t233 + 8 > $__astroCompiler_N) __oob($t233);
$t234 = $l0 + 12; $t235 = unpack('P', $__astroCompiler_M, $t233)[1]; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
__st64($__astroCompiler_M, $t234, $t235);
$t236 = $l3 + 20; if ($t236 < 0 || $t236 + 8 > $__astroCompiler_N) __oob($t236);
$t237 = $l0 + 4; $t238 = unpack('P', $__astroCompiler_M, $t236)[1]; if ($t237 < 0 || $t237 + 8 > $__astroCompiler_N) __oob($t237);
__st64($__astroCompiler_M, $t237, $t238);
break 4;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1204328, 1);
do {
$t239 = $l3 + 16; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$l1 = unpack('V', $__astroCompiler_M, $t239)[1];
$t240 = ($l1 === 4294967294);
if ($t240) { break 1; }
$t241 = $l3 + 44; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$t242 = $l0 + 28; $t243 = unpack('V', $__astroCompiler_M, $t241)[1]; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$__astroCompiler_M[$t242] = chr($t243 & 255); $__astroCompiler_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroCompiler_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroCompiler_M[$t242 + 3] = chr(($t243 >> 24) & 255);
$t244 = $l3 + 36; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
$t245 = $l0 + 20; $t246 = unpack('P', $__astroCompiler_M, $t244)[1]; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
__st64($__astroCompiler_M, $t245, $t246);
$t247 = $l3 + 28; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l0 + 12; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
$t250 = $l3 + 20; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
$t251 = $l0 + 4; $t252 = unpack('P', $__astroCompiler_M, $t250)[1]; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
__st64($__astroCompiler_M, $t251, $t252);
break 4;
} while (false);
C7413::f7413($l0, $l9, $l2);
break 2;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1204328, 1);
do {
$t253 = $l3 + 16; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$l1 = unpack('V', $__astroCompiler_M, $t253)[1];
$t254 = ($l1 === 4294967294);
if ($t254) { break 1; }
$t255 = $l3 + 44; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$t256 = $l0 + 28; $t257 = unpack('V', $__astroCompiler_M, $t255)[1]; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$__astroCompiler_M[$t256] = chr($t257 & 255); $__astroCompiler_M[$t256 + 1] = chr(($t257 >> 8) & 255); $__astroCompiler_M[$t256 + 2] = chr(($t257 >> 16) & 255); $__astroCompiler_M[$t256 + 3] = chr(($t257 >> 24) & 255);
$t258 = $l3 + 36; if ($t258 < 0 || $t258 + 8 > $__astroCompiler_N) __oob($t258);
$t259 = $l0 + 20; $t260 = unpack('P', $__astroCompiler_M, $t258)[1]; if ($t259 < 0 || $t259 + 8 > $__astroCompiler_N) __oob($t259);
__st64($__astroCompiler_M, $t259, $t260);
$t261 = $l3 + 28; if ($t261 < 0 || $t261 + 8 > $__astroCompiler_N) __oob($t261);
$t262 = $l0 + 12; $t263 = unpack('P', $__astroCompiler_M, $t261)[1]; if ($t262 < 0 || $t262 + 8 > $__astroCompiler_N) __oob($t262);
__st64($__astroCompiler_M, $t262, $t263);
$t264 = $l3 + 20; if ($t264 < 0 || $t264 + 8 > $__astroCompiler_N) __oob($t264);
$t265 = $l0 + 4; $t266 = unpack('P', $__astroCompiler_M, $t264)[1]; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
__st64($__astroCompiler_M, $t265, $t266);
break 3;
} while (false);
C10177::f10177($l0, $l4, $l2);
} while (false);
C9022::f9022(($l3 + 8) & 0xFFFFFFFF);
C9022::f9022($l3);
break 3;
} while (false);
$t267 = $l0; $t268 = $l1; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$__astroCompiler_M[$t267] = chr($t268 & 255); $__astroCompiler_M[$t267 + 1] = chr(($t268 >> 8) & 255); $__astroCompiler_M[$t267 + 2] = chr(($t268 >> 16) & 255); $__astroCompiler_M[$t267 + 3] = chr(($t268 >> 24) & 255);
C9022::f9022(($l3 + 8) & 0xFFFFFFFF);
C9022::f9022($l3);
break 2;
} while (false);
C10177::f10177($l0, $l4, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
