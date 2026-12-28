<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11019 {
public static function f11019($l0, $l1) {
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
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 28, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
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
do {
do {
do {
$t22 = $l2 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$l6 = ($l5) ? $l5 : 1198568;
$t23 = $l2 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = ($l5) ? (unpack('V', $__astroCompiler_M, $t23)[1]) : 1;
$t24 = C716::f716($l6, $l5, 1199107, 5);
$t25 = $t24;
if ($t25) { break 1; }
$t26 = C716::f716($l6, $l5, 1199112, 6);
$t27 = $t26;
if ($t27) { break 2; }
$t28 = C716::f716($l6, $l5, 1199245, 12);
$t29 = $t28;
if ($t29) { break 3; }
$t30 = C716::f716($l6, $l5, 1213044, 11);
$t31 = $t30;
if ($t31) { break 4; }
$t32 = C716::f716($l6, $l5, 1213055, 14);
$t33 = $t32;
if ($t33) { break 5; }
$t34 = C716::f716($l6, $l5, 1213069, 15);
$t35 = $t34;
if ($t35) { break 6; }
$t36 = C716::f716($l6, $l5, 1213084, 28);
$t37 = $t36;
if ($t37) { break 7; }
$t38 = C716::f716($l6, $l5, 1213112, 26);
$t39 = $t38;
if ($t39) { break 8; }
$t40 = C716::f716($l6, $l5, 1213138, 12);
$t41 = $t40;
if ($t41) { break 9; }
$t42 = C716::f716($l6, $l5, 1212837, 10);
$t43 = $t42;
if ($t43) { break 10; }
$t44 = C716::f716($l6, $l5, 1213150, 4);
$t45 = $t44;
if ($t45) { break 11; }
$t46 = C716::f716($l6, $l5, 1201076, 4);
$t47 = $t46;
if ($t47) { break 12; }
$t48 = C716::f716($l6, $l5, 1213154, 6);
$t49 = $t48;
if ($t49) { break 13; }
$t50 = C716::f716($l6, $l5, 1213160, 20);
$t51 = $t50;
if ($t51) { break 14; }
$t52 = C716::f716($l6, $l5, 1199085, 5);
$t53 = $t52;
if ($t53) { break 15; }
$t54 = C716::f716($l6, $l5, 1213180, 11);
$t55 = $t54;
if ($t55) { break 16; }
$t56 = C716::f716($l6, $l5, 1213191, 10);
$t57 = $t56;
if ($t57) { break 17; }
$t58 = C716::f716($l6, $l5, 1213201, 11);
$t59 = $t58;
if ($t59) { break 18; }
$t60 = C716::f716($l6, $l5, 1213212, 13);
$t61 = $t60;
if ($t61) { break 19; }
$t62 = C716::f716($l6, $l5, 1213225, 15);
$t63 = $t62;
if ($t63) { break 20; }
$t64 = C716::f716($l6, $l5, 1208676, 7);
$t65 = $t64;
if ($t65) { break 21; }
$t66 = C716::f716($l6, $l5, 1213240, 5);
$t67 = $t66;
if ($t67) { break 22; }
$t68 = C716::f716($l6, $l5, 1213245, 11);
$t69 = $t68;
if ($t69) { break 23; }
$t70 = C716::f716($l6, $l5, 1213256, 9);
$t71 = $t70;
if ($t71) { break 24; }
$t72 = C716::f716($l6, $l5, 1213265, 12);
$t73 = $t72;
if ($t73) { break 25; }
$t74 = C716::f716($l6, $l5, 1213277, 17);
$t75 = $t74;
if ($t75) { break 26; }
$t76 = C716::f716($l6, $l5, 1213294, 19);
$t77 = $t76;
if ($t77) { break 27; }
$t78 = C716::f716($l6, $l5, 1213313, 9);
$t79 = $t78;
if ($t79) { break 28; }
$t80 = C716::f716($l6, $l5, 1213322, 22);
$t81 = $t80;
if ($t81) { break 29; }
$t82 = C716::f716($l6, $l5, 1213344, 28);
$t83 = $t82;
if ($t83) { break 30; }
$t84 = C716::f716($l6, $l5, 1213372, 16);
$t85 = $t84;
if ($t85) { break 31; }
$t86 = C716::f716($l6, $l5, 1213388, 13);
$t87 = $t86;
if ($t87) { break 32; }
$t88 = C716::f716($l6, $l5, 1213401, 20);
$t89 = $t88;
if ($t89) { break 33; }
$t90 = C716::f716($l6, $l5, 1213421, 20);
$t91 = $t90;
if ($t91) { break 34; }
$t92 = C716::f716($l6, $l5, 1213441, 12);
$t93 = $t92;
if ($t93) { break 35; }
$t94 = C716::f716($l6, $l5, 1213453, 13);
$t95 = $t94;
if ($t95) { break 36; }
$t96 = C716::f716($l6, $l5, 1213466, 19);
$t97 = $t96;
if ($t97) { break 37; }
$t98 = C716::f716($l6, $l5, 1213485, 26);
$t99 = $t98;
if ($t99) { break 38; }
do {
$t100 = C716::f716($l6, $l5, 1213511, 23);
$t101 = $t100;
if ($t101) { break 1; }
C7514::f7514($l2, $l1);
$t102 = $l2; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$l7 = unpack('P', $__astroCompiler_M, $t102)[1];
$t103 = $l0 + 32; $t104 = $l3; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l0 + 28; $t106 = $l4; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l0 + 8; $t108 = $l7; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l0; $t110 = 12884901887; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
break 40;
} while (false);
$t111 = $l0; $t112 = 4294967294; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l0 + 4; $t114 = 38; if ($t113 < 0 || $t113 + 1 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255);
break 39;
} while (false);
$t115 = $l0; $t116 = 4294967294; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l0 + 4; $t118 = 0; if ($t117 < 0 || $t117 + 1 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255);
break 38;
} while (false);
$t119 = $l0; $t120 = 4294967294; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l0 + 4; $t122 = 1; if ($t121 < 0 || $t121 + 1 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255);
break 37;
} while (false);
$t123 = $l0; $t124 = 4294967294; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l0 + 4; $t126 = 2; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255);
break 36;
} while (false);
$t127 = $l0; $t128 = 4294967294; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l0 + 4; $t130 = 3; if ($t129 < 0 || $t129 + 1 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255);
break 35;
} while (false);
$t131 = $l0; $t132 = 4294967294; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l0 + 4; $t134 = 4; if ($t133 < 0 || $t133 + 1 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255);
break 34;
} while (false);
$t135 = $l0; $t136 = 4294967294; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l0 + 4; $t138 = 5; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255);
break 33;
} while (false);
$t139 = $l0; $t140 = 4294967294; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l0 + 4; $t142 = 6; if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255);
break 32;
} while (false);
$t143 = $l0; $t144 = 4294967294; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l0 + 4; $t146 = 7; if ($t145 < 0 || $t145 + 1 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255);
break 31;
} while (false);
$t147 = $l0; $t148 = 4294967294; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l0 + 4; $t150 = 8; if ($t149 < 0 || $t149 + 1 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255);
break 30;
} while (false);
$t151 = $l0; $t152 = 4294967294; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l0 + 4; $t154 = 9; if ($t153 < 0 || $t153 + 1 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255);
break 29;
} while (false);
$t155 = $l0; $t156 = 4294967294; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l0 + 4; $t158 = 10; if ($t157 < 0 || $t157 + 1 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255);
break 28;
} while (false);
$t159 = $l0; $t160 = 4294967294; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l0 + 4; $t162 = 11; if ($t161 < 0 || $t161 + 1 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255);
break 27;
} while (false);
$t163 = $l0; $t164 = 4294967294; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l0 + 4; $t166 = 12; if ($t165 < 0 || $t165 + 1 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255);
break 26;
} while (false);
$t167 = $l0; $t168 = 4294967294; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l0 + 4; $t170 = 13; if ($t169 < 0 || $t169 + 1 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255);
break 25;
} while (false);
$t171 = $l0; $t172 = 4294967294; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l0 + 4; $t174 = 14; if ($t173 < 0 || $t173 + 1 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255);
break 24;
} while (false);
$t175 = $l0; $t176 = 4294967294; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l0 + 4; $t178 = 15; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255);
break 23;
} while (false);
$t179 = $l0; $t180 = 4294967294; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l0 + 4; $t182 = 16; if ($t181 < 0 || $t181 + 1 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255);
break 22;
} while (false);
$t183 = $l0; $t184 = 4294967294; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l0 + 4; $t186 = 17; if ($t185 < 0 || $t185 + 1 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255);
break 21;
} while (false);
$t187 = $l0; $t188 = 4294967294; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255); $__astroCompiler_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroCompiler_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroCompiler_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l0 + 4; $t190 = 18; if ($t189 < 0 || $t189 + 1 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255);
break 20;
} while (false);
$t191 = $l0; $t192 = 4294967294; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$__astroCompiler_M[$t191] = chr($t192 & 255); $__astroCompiler_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroCompiler_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroCompiler_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$t193 = $l0 + 4; $t194 = 19; if ($t193 < 0 || $t193 + 1 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255);
break 19;
} while (false);
$t195 = $l0; $t196 = 4294967294; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l0 + 4; $t198 = 20; if ($t197 < 0 || $t197 + 1 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255);
break 18;
} while (false);
$t199 = $l0; $t200 = 4294967294; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255); $__astroCompiler_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroCompiler_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroCompiler_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l0 + 4; $t202 = 21; if ($t201 < 0 || $t201 + 1 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255);
break 17;
} while (false);
$t203 = $l0; $t204 = 4294967294; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255); $__astroCompiler_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroCompiler_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroCompiler_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l0 + 4; $t206 = 22; if ($t205 < 0 || $t205 + 1 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255);
break 16;
} while (false);
$t207 = $l0; $t208 = 4294967294; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255); $__astroCompiler_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroCompiler_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroCompiler_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$t209 = $l0 + 4; $t210 = 23; if ($t209 < 0 || $t209 + 1 > $__astroCompiler_N) __oob($t209);
$__astroCompiler_M[$t209] = chr($t210 & 255);
break 15;
} while (false);
$t211 = $l0; $t212 = 4294967294; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l0 + 4; $t214 = 24; if ($t213 < 0 || $t213 + 1 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255);
break 14;
} while (false);
$t215 = $l0; $t216 = 4294967294; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255); $__astroCompiler_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroCompiler_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroCompiler_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$t217 = $l0 + 4; $t218 = 25; if ($t217 < 0 || $t217 + 1 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255);
break 13;
} while (false);
$t219 = $l0; $t220 = 4294967294; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255); $__astroCompiler_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroCompiler_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroCompiler_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l0 + 4; $t222 = 26; if ($t221 < 0 || $t221 + 1 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255);
break 12;
} while (false);
$t223 = $l0; $t224 = 4294967294; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255); $__astroCompiler_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroCompiler_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroCompiler_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l0 + 4; $t226 = 27; if ($t225 < 0 || $t225 + 1 > $__astroCompiler_N) __oob($t225);
$__astroCompiler_M[$t225] = chr($t226 & 255);
break 11;
} while (false);
$t227 = $l0; $t228 = 4294967294; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255); $__astroCompiler_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroCompiler_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroCompiler_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$t229 = $l0 + 4; $t230 = 28; if ($t229 < 0 || $t229 + 1 > $__astroCompiler_N) __oob($t229);
$__astroCompiler_M[$t229] = chr($t230 & 255);
break 10;
} while (false);
$t231 = $l0; $t232 = 4294967294; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$__astroCompiler_M[$t231] = chr($t232 & 255); $__astroCompiler_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroCompiler_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroCompiler_M[$t231 + 3] = chr(($t232 >> 24) & 255);
$t233 = $l0 + 4; $t234 = 29; if ($t233 < 0 || $t233 + 1 > $__astroCompiler_N) __oob($t233);
$__astroCompiler_M[$t233] = chr($t234 & 255);
break 9;
} while (false);
$t235 = $l0; $t236 = 4294967294; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$__astroCompiler_M[$t235] = chr($t236 & 255); $__astroCompiler_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroCompiler_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroCompiler_M[$t235 + 3] = chr(($t236 >> 24) & 255);
$t237 = $l0 + 4; $t238 = 30; if ($t237 < 0 || $t237 + 1 > $__astroCompiler_N) __oob($t237);
$__astroCompiler_M[$t237] = chr($t238 & 255);
break 8;
} while (false);
$t239 = $l0; $t240 = 4294967294; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255); $__astroCompiler_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroCompiler_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroCompiler_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l0 + 4; $t242 = 31; if ($t241 < 0 || $t241 + 1 > $__astroCompiler_N) __oob($t241);
$__astroCompiler_M[$t241] = chr($t242 & 255);
break 7;
} while (false);
$t243 = $l0; $t244 = 4294967294; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$__astroCompiler_M[$t243] = chr($t244 & 255); $__astroCompiler_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroCompiler_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroCompiler_M[$t243 + 3] = chr(($t244 >> 24) & 255);
$t245 = $l0 + 4; $t246 = 32; if ($t245 < 0 || $t245 + 1 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255);
break 6;
} while (false);
$t247 = $l0; $t248 = 4294967294; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$__astroCompiler_M[$t247] = chr($t248 & 255); $__astroCompiler_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroCompiler_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroCompiler_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$t249 = $l0 + 4; $t250 = 33; if ($t249 < 0 || $t249 + 1 > $__astroCompiler_N) __oob($t249);
$__astroCompiler_M[$t249] = chr($t250 & 255);
break 5;
} while (false);
$t251 = $l0; $t252 = 4294967294; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$__astroCompiler_M[$t251] = chr($t252 & 255); $__astroCompiler_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroCompiler_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroCompiler_M[$t251 + 3] = chr(($t252 >> 24) & 255);
$t253 = $l0 + 4; $t254 = 34; if ($t253 < 0 || $t253 + 1 > $__astroCompiler_N) __oob($t253);
$__astroCompiler_M[$t253] = chr($t254 & 255);
break 4;
} while (false);
$t255 = $l0; $t256 = 4294967294; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$__astroCompiler_M[$t255] = chr($t256 & 255); $__astroCompiler_M[$t255 + 1] = chr(($t256 >> 8) & 255); $__astroCompiler_M[$t255 + 2] = chr(($t256 >> 16) & 255); $__astroCompiler_M[$t255 + 3] = chr(($t256 >> 24) & 255);
$t257 = $l0 + 4; $t258 = 35; if ($t257 < 0 || $t257 + 1 > $__astroCompiler_N) __oob($t257);
$__astroCompiler_M[$t257] = chr($t258 & 255);
break 3;
} while (false);
$t259 = $l0; $t260 = 4294967294; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255); $__astroCompiler_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroCompiler_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroCompiler_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l0 + 4; $t262 = 36; if ($t261 < 0 || $t261 + 1 > $__astroCompiler_N) __oob($t261);
$__astroCompiler_M[$t261] = chr($t262 & 255);
break 2;
} while (false);
$t263 = $l0; $t264 = 4294967294; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l0 + 4; $t266 = 37; if ($t265 < 0 || $t265 + 1 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
