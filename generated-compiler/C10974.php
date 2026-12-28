<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10974 {
public static function f10974($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7511::f7511(($l2 + 24) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C10468::f10468(($l2 + 32) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 36; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l2 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 === 4294967295);
if ($t4) { break 1; }
$t5 = $l2 + 48; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 40; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 56; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 28; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0 + 8; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
C244::f244(($l2 + 16) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 13, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t22 = $l2 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$l6 = ($l5) ? $l5 : 1198568;
$t23 = $l2 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = ($l5) ? (unpack('V', $__astroCompiler_M, $t23)[1]) : 1;
$t24 = C716::f716($l6, $l5, 1206194, 4);
$t25 = $t24;
if ($t25) { break 1; }
$t26 = C716::f716($l6, $l5, 1205716, 7);
$t27 = $t26;
if ($t27) { break 2; }
$t28 = C716::f716($l6, $l5, 1204436, 4);
$t29 = $t28;
if ($t29) { break 3; }
$t30 = C716::f716($l6, $l5, 1208660, 12);
$t31 = $t30;
if ($t31) { break 4; }
$t32 = C716::f716($l6, $l5, 1208672, 4);
$t33 = $t32;
if ($t33) { break 5; }
$t34 = C716::f716($l6, $l5, 1208676, 7);
$t35 = $t34;
if ($t35) { break 6; }
$t36 = C716::f716($l6, $l5, 1208683, 8);
$t37 = $t36;
if ($t37) { break 7; }
$t38 = C716::f716($l6, $l5, 1208691, 4);
$t39 = $t38;
if ($t39) { break 8; }
$t40 = C716::f716($l6, $l5, 1208695, 4);
$t41 = $t40;
if ($t41) { break 9; }
$t42 = C716::f716($l6, $l5, 1208699, 9);
$t43 = $t42;
if ($t43) { break 10; }
$t44 = C716::f716($l6, $l5, 1206507, 4);
$t45 = $t44;
if ($t45) { break 11; }
$t46 = C716::f716($l6, $l5, 1208708, 13);
$t47 = $t46;
if ($t47) { break 12; }
$t48 = C716::f716($l6, $l5, 1208721, 5);
$t49 = $t48;
if ($t49) { break 13; }
$t50 = C716::f716($l6, $l5, 1206733, 4);
$t51 = $t50;
if ($t51) { break 14; }
$t52 = C716::f716($l6, $l5, 1208726, 4);
$t53 = $t52;
if ($t53) { break 15; }
$t54 = C716::f716($l6, $l5, 1208730, 7);
$t55 = $t54;
if ($t55) { break 16; }
$t56 = C716::f716($l6, $l5, 1208737, 11);
$t57 = $t56;
if ($t57) { break 17; }
$t58 = C716::f716($l6, $l5, 1208748, 4);
$t59 = $t58;
if ($t59) { break 18; }
$t60 = C716::f716($l6, $l5, 1208752, 8);
$t61 = $t60;
if ($t61) { break 19; }
$t62 = C716::f716($l6, $l5, 1208760, 8);
$t63 = $t62;
if ($t63) { break 20; }
$t64 = C716::f716($l6, $l5, 1208768, 8);
$t65 = $t64;
if ($t65) { break 21; }
$t66 = C716::f716($l6, $l5, 1208776, 9);
$t67 = $t66;
if ($t67) { break 22; }
$t68 = C716::f716($l6, $l5, 1208785, 9);
$t69 = $t68;
if ($t69) { break 23; }
$t70 = C716::f716($l6, $l5, 1208794, 8);
$t71 = $t70;
if ($t71) { break 24; }
$t72 = C716::f716($l6, $l5, 1208802, 9);
$t73 = $t72;
if ($t73) { break 25; }
$t74 = C716::f716($l6, $l5, 1208811, 9);
$t75 = $t74;
if ($t75) { break 26; }
$t76 = C716::f716($l6, $l5, 1208820, 8);
$t77 = $t76;
if ($t77) { break 27; }
$t78 = C716::f716($l6, $l5, 1208828, 9);
$t79 = $t78;
if ($t79) { break 28; }
$t80 = C716::f716($l6, $l5, 1208837, 9);
$t81 = $t80;
if ($t81) { break 29; }
$t82 = C716::f716($l6, $l5, 1208846, 11);
$t83 = $t82;
if ($t83) { break 30; }
$t84 = C716::f716($l6, $l5, 1208857, 11);
$t85 = $t84;
if ($t85) { break 31; }
$t86 = C716::f716($l6, $l5, 1208868, 10);
$t87 = $t86;
if ($t87) { break 32; }
$t88 = C716::f716($l6, $l5, 1208878, 10);
$t89 = $t88;
if ($t89) { break 33; }
$t90 = C716::f716($l6, $l5, 1208888, 10);
$t91 = $t90;
if ($t91) { break 34; }
$t92 = C716::f716($l6, $l5, 1208898, 7);
$t93 = $t92;
if ($t93) { break 35; }
do {
$t94 = C716::f716($l6, $l5, 1208905, 8);
$t95 = $t94;
if ($t95) { break 1; }
C7514::f7514($l2, $l1);
$t96 = $l2; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$l7 = unpack('P', $__astroCompiler_M, $t96)[1];
$t97 = $l0 + 32; $t98 = $l3; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0 + 28; $t100 = $l4; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0 + 8; $t102 = $l7; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l0; $t104 = 12884901887; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
break 37;
} while (false);
$t105 = $l0; $t106 = 4294967294; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l0 + 4; $t108 = 35; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
break 36;
} while (false);
$t109 = $l0; $t110 = 4294967294; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l0 + 4; $t112 = 0; if ($t111 < 0 || $t111 + 1 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255);
break 35;
} while (false);
$t113 = $l0; $t114 = 4294967294; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l0 + 4; $t116 = 1; if ($t115 < 0 || $t115 + 1 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255);
break 34;
} while (false);
$t117 = $l0; $t118 = 4294967294; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0 + 4; $t120 = 2; if ($t119 < 0 || $t119 + 1 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255);
break 33;
} while (false);
$t121 = $l0; $t122 = 4294967294; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l0 + 4; $t124 = 3; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255);
break 32;
} while (false);
$t125 = $l0; $t126 = 4294967294; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l0 + 4; $t128 = 4; if ($t127 < 0 || $t127 + 1 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255);
break 31;
} while (false);
$t129 = $l0; $t130 = 4294967294; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l0 + 4; $t132 = 5; if ($t131 < 0 || $t131 + 1 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255);
break 30;
} while (false);
$t133 = $l0; $t134 = 4294967294; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l0 + 4; $t136 = 6; if ($t135 < 0 || $t135 + 1 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255);
break 29;
} while (false);
$t137 = $l0; $t138 = 4294967294; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l0 + 4; $t140 = 7; if ($t139 < 0 || $t139 + 1 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255);
break 28;
} while (false);
$t141 = $l0; $t142 = 4294967294; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l0 + 4; $t144 = 8; if ($t143 < 0 || $t143 + 1 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255);
break 27;
} while (false);
$t145 = $l0; $t146 = 4294967294; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l0 + 4; $t148 = 9; if ($t147 < 0 || $t147 + 1 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255);
break 26;
} while (false);
$t149 = $l0; $t150 = 4294967294; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l0 + 4; $t152 = 10; if ($t151 < 0 || $t151 + 1 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255);
break 25;
} while (false);
$t153 = $l0; $t154 = 4294967294; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l0 + 4; $t156 = 11; if ($t155 < 0 || $t155 + 1 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255);
break 24;
} while (false);
$t157 = $l0; $t158 = 4294967294; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l0 + 4; $t160 = 12; if ($t159 < 0 || $t159 + 1 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255);
break 23;
} while (false);
$t161 = $l0; $t162 = 4294967294; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l0 + 4; $t164 = 13; if ($t163 < 0 || $t163 + 1 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255);
break 22;
} while (false);
$t165 = $l0; $t166 = 4294967294; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l0 + 4; $t168 = 14; if ($t167 < 0 || $t167 + 1 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255);
break 21;
} while (false);
$t169 = $l0; $t170 = 4294967294; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l0 + 4; $t172 = 15; if ($t171 < 0 || $t171 + 1 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255);
break 20;
} while (false);
$t173 = $l0; $t174 = 4294967294; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l0 + 4; $t176 = 16; if ($t175 < 0 || $t175 + 1 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255);
break 19;
} while (false);
$t177 = $l0; $t178 = 4294967294; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255); $__astroCompiler_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroCompiler_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroCompiler_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$t179 = $l0 + 4; $t180 = 17; if ($t179 < 0 || $t179 + 1 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255);
break 18;
} while (false);
$t181 = $l0; $t182 = 4294967294; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l0 + 4; $t184 = 18; if ($t183 < 0 || $t183 + 1 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255);
break 17;
} while (false);
$t185 = $l0; $t186 = 4294967294; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l0 + 4; $t188 = 19; if ($t187 < 0 || $t187 + 1 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255);
break 16;
} while (false);
$t189 = $l0; $t190 = 4294967294; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255); $__astroCompiler_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroCompiler_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroCompiler_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$t191 = $l0 + 4; $t192 = 20; if ($t191 < 0 || $t191 + 1 > $__astroCompiler_N) __oob($t191);
$__astroCompiler_M[$t191] = chr($t192 & 255);
break 15;
} while (false);
$t193 = $l0; $t194 = 4294967294; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255); $__astroCompiler_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroCompiler_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroCompiler_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$t195 = $l0 + 4; $t196 = 21; if ($t195 < 0 || $t195 + 1 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255);
break 14;
} while (false);
$t197 = $l0; $t198 = 4294967294; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255); $__astroCompiler_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroCompiler_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroCompiler_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = $l0 + 4; $t200 = 22; if ($t199 < 0 || $t199 + 1 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255);
break 13;
} while (false);
$t201 = $l0; $t202 = 4294967294; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l0 + 4; $t204 = 23; if ($t203 < 0 || $t203 + 1 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255);
break 12;
} while (false);
$t205 = $l0; $t206 = 4294967294; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l0 + 4; $t208 = 24; if ($t207 < 0 || $t207 + 1 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255);
break 11;
} while (false);
$t209 = $l0; $t210 = 4294967294; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$__astroCompiler_M[$t209] = chr($t210 & 255); $__astroCompiler_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroCompiler_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroCompiler_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$t211 = $l0 + 4; $t212 = 25; if ($t211 < 0 || $t211 + 1 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255);
break 10;
} while (false);
$t213 = $l0; $t214 = 4294967294; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroCompiler_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroCompiler_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l0 + 4; $t216 = 26; if ($t215 < 0 || $t215 + 1 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255);
break 9;
} while (false);
$t217 = $l0; $t218 = 4294967294; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255); $__astroCompiler_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroCompiler_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroCompiler_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l0 + 4; $t220 = 27; if ($t219 < 0 || $t219 + 1 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255);
break 8;
} while (false);
$t221 = $l0; $t222 = 4294967294; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l0 + 4; $t224 = 28; if ($t223 < 0 || $t223 + 1 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255);
break 7;
} while (false);
$t225 = $l0; $t226 = 4294967294; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$__astroCompiler_M[$t225] = chr($t226 & 255); $__astroCompiler_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroCompiler_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroCompiler_M[$t225 + 3] = chr(($t226 >> 24) & 255);
$t227 = $l0 + 4; $t228 = 29; if ($t227 < 0 || $t227 + 1 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255);
break 6;
} while (false);
$t229 = $l0; $t230 = 4294967294; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$__astroCompiler_M[$t229] = chr($t230 & 255); $__astroCompiler_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroCompiler_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroCompiler_M[$t229 + 3] = chr(($t230 >> 24) & 255);
$t231 = $l0 + 4; $t232 = 30; if ($t231 < 0 || $t231 + 1 > $__astroCompiler_N) __oob($t231);
$__astroCompiler_M[$t231] = chr($t232 & 255);
break 5;
} while (false);
$t233 = $l0; $t234 = 4294967294; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$__astroCompiler_M[$t233] = chr($t234 & 255); $__astroCompiler_M[$t233 + 1] = chr(($t234 >> 8) & 255); $__astroCompiler_M[$t233 + 2] = chr(($t234 >> 16) & 255); $__astroCompiler_M[$t233 + 3] = chr(($t234 >> 24) & 255);
$t235 = $l0 + 4; $t236 = 31; if ($t235 < 0 || $t235 + 1 > $__astroCompiler_N) __oob($t235);
$__astroCompiler_M[$t235] = chr($t236 & 255);
break 4;
} while (false);
$t237 = $l0; $t238 = 4294967294; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$__astroCompiler_M[$t237] = chr($t238 & 255); $__astroCompiler_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroCompiler_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroCompiler_M[$t237 + 3] = chr(($t238 >> 24) & 255);
$t239 = $l0 + 4; $t240 = 32; if ($t239 < 0 || $t239 + 1 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255);
break 3;
} while (false);
$t241 = $l0; $t242 = 4294967294; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$__astroCompiler_M[$t241] = chr($t242 & 255); $__astroCompiler_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroCompiler_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroCompiler_M[$t241 + 3] = chr(($t242 >> 24) & 255);
$t243 = $l0 + 4; $t244 = 33; if ($t243 < 0 || $t243 + 1 > $__astroCompiler_N) __oob($t243);
$__astroCompiler_M[$t243] = chr($t244 & 255);
break 2;
} while (false);
$t245 = $l0; $t246 = 4294967294; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
$t247 = $l0 + 4; $t248 = 34; if ($t247 < 0 || $t247 + 1 > $__astroCompiler_N) __oob($t247);
$__astroCompiler_M[$t247] = chr($t248 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
