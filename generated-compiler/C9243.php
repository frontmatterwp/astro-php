<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9243 {
public static function f9243($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 36; $t1 = $l5; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$l1 = $l4;
$l8 = $l5;
do {
$t5 = ($l5 !== 4294967295);
if ($t5) { break 1; }
$t6 = $l4 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
} while (false);
$t8 = $l7 + 57; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l9 = ord($__astroCompiler_M[$t8]);
C7513::f7513(($l6 + 24) & 0xFFFFFFFF, ($l6 + 42) & 0xFFFFFFFF, 22, $l1, $l8);
do {
do {
do {
do {
$t9 = $l6 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$l8 = ($l1) ? $l1 : 1198568;
$t10 = $l6 + 28; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l10 = ($l1) ? (unpack('V', $__astroCompiler_M, $t10)[1]) : 1;
$t11 = C716::f716($l8, $l10, 1213240, 5);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l1 = 2147483650;
break 2;
} while (false);
do {
$t13 = C716::f716($l8, $l10, 1218099, 6);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$l1 = 2147483651;
break 2;
} while (false);
do {
$t15 = C716::f716($l8, $l10, 1218105, 5);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$l1 = 2147483652;
break 2;
} while (false);
do {
$t17 = C716::f716($l8, $l10, 1218110, 13);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$l1 = 2147483653;
break 2;
} while (false);
do {
$t19 = C716::f716($l8, $l10, 1218123, 12);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$l1 = 2147483654;
break 2;
} while (false);
do {
$t21 = C716::f716($l8, $l10, 1218135, 7);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
$l1 = 2147483655;
break 2;
} while (false);
do {
$t23 = C716::f716($l8, $l10, 1218142, 4);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$l1 = 2147483656;
break 2;
} while (false);
do {
$t25 = C716::f716($l8, $l10, 1218146, 6);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
$l1 = 2147483657;
break 2;
} while (false);
do {
$t27 = C716::f716($l8, $l10, 1218152, 7);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
$l1 = 2147483658;
break 2;
} while (false);
do {
$t29 = C716::f716($l8, $l10, 1209021, 6);
$t30 = ($t29 === 0);
if ($t30) { break 1; }
$l1 = 2147483659;
break 2;
} while (false);
do {
$t31 = C716::f716($l8, $l10, 1218159, 7);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
$l1 = 2147483660;
break 2;
} while (false);
do {
$t33 = C716::f716($l8, $l10, 1218166, 9);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$l1 = 2147483661;
break 2;
} while (false);
do {
$t35 = C716::f716($l8, $l10, 1218175, 7);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
$l1 = 2147483662;
break 2;
} while (false);
do {
$t37 = C716::f716($l8, $l10, 1218182, 5);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$l1 = 2147483663;
break 2;
} while (false);
do {
$t39 = C716::f716($l8, $l10, 1218187, 13);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$l1 = 2147483664;
break 2;
} while (false);
$l1 = 2147483665;
do {
$t41 = C716::f716($l8, $l10, 1218200, 10);
$t42 = $t41;
if ($t42) { break 1; }
do {
$t43 = C716::f716($l8, $l10, 1218210, 19);
$t44 = $t43;
if ($t44) { break 1; }
do {
$t45 = C716::f716($l8, $l10, 1218229, 16);
$t46 = $t45;
if ($t46) { break 1; }
do {
$t47 = C716::f716($l8, $l10, 1218245, 14);
$t48 = $t47;
if ($t48) { break 1; }
do {
$t49 = C716::f716($l8, $l10, 1207458, 4);
$t50 = ($t49 === 0);
if ($t50) { break 1; }
$l1 = 2147483666;
break 6;
} while (false);
do {
$t51 = C716::f716($l8, $l10, 1218259, 6);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$l1 = 2147483667;
break 6;
} while (false);
do {
$t53 = C716::f716($l8, $l10, 1218265, 5);
$t54 = ($t53 === 0);
if ($t54) { break 1; }
$l1 = 2147483668;
break 6;
} while (false);
do {
$t55 = C716::f716($l8, $l10, 1218270, 18);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
$l1 = 2147483669;
break 6;
} while (false);
do {
$t57 = C716::f716($l8, $l10, 1218288, 12);
$t58 = ($t57 === 0);
if ($t58) { break 1; }
$l1 = 2147483670;
break 6;
} while (false);
do {
$t59 = C716::f716($l8, $l10, 1218300, 7);
$t60 = ($t59 === 0);
if ($t60) { break 1; }
$l1 = 2147483671;
break 6;
} while (false);
$l1 = 2147483672;
$t61 = C716::f716($l8, $l10, 1218307, 8);
$t62 = $t61;
if ($t62) { break 4; }
$t63 = C716::f716($l8, $l10, 1218315, 16);
$t64 = $t63;
if ($t64) { break 3; }
$t65 = C716::f716($l8, $l10, 1218331, 13);
$t66 = $t65;
if ($t66) { break 2; }
do {
$t67 = C716::f716($l8, $l10, 1218344, 4);
$t68 = ($t67 === 0);
if ($t68) { break 1; }
$l1 = 2147483673;
break 6;
} while (false);
do {
$t69 = C716::f716($l8, $l10, 1218348, 10);
$t70 = ($t69 === 0);
if ($t70) { break 1; }
$l1 = 2147483674;
break 6;
} while (false);
do {
$t71 = C716::f716($l8, $l10, 1218358, 6);
$t72 = ($t71 === 0);
if ($t72) { break 1; }
$l1 = 2147483675;
break 6;
} while (false);
do {
$t73 = C716::f716($l8, $l10, 1218364, 13);
$t74 = ($t73 === 0);
if ($t74) { break 1; }
$l1 = 2147483679;
break 6;
} while (false);
$l1 = $l9 & 8;
do {
do {
do {
do {
do {
do {
$t75 = C716::f716($l8, $l10, 1218377, 14);
$t76 = $t75;
if ($t76) { break 1; }
$t77 = C716::f716($l8, $l10, 1218391, 13);
$t78 = $t77;
if ($t78) { break 2; }
$t79 = C716::f716($l8, $l10, 1218404, 12);
$t80 = $t79;
if ($t80) { break 3; }
$t81 = C716::f716($l8, $l10, 1218416, 7);
$t82 = ($t81 === 0);
if ($t82) { break 4; }
$l1 = 2147483680;
break 11;
} while (false);
$t83 = ($l1 === 0);
if ($t83) { break 4; }
$l1 = 2147483676;
break 10;
} while (false);
$t84 = ($l1 === 0);
if ($t84) { break 3; }
$l1 = 2147483677;
break 9;
} while (false);
$t85 = ($l1 === 0);
if ($t85) { break 2; }
$l1 = 2147483678;
break 8;
} while (false);
do {
$t86 = C716::f716($l8, $l10, 1218423, 7);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
$l1 = 2147483681;
break 8;
} while (false);
do {
$t88 = C716::f716($l8, $l10, 1218430, 8);
$t89 = ($t88 === 0);
if ($t89) { break 1; }
$l1 = 2147483682;
break 8;
} while (false);
$l1 = 2147483683;
$t90 = C716::f716($l8, $l10, 1218438, 9);
$t91 = $t90;
if ($t91) { break 6; }
$t92 = C716::f716($l8, $l10, 1218447, 14);
$t93 = $t92;
if ($t93) { break 4; }
$l1 = 2147483684;
$t94 = C716::f716($l8, $l10, 1218461, 10);
$t95 = $t94;
if ($t95) { break 6; }
$t96 = C716::f716($l8, $l10, 1218471, 15);
$t97 = $t96;
if ($t97) { break 4; }
$l1 = 2147483685;
$t98 = C716::f716($l8, $l10, 1218486, 17);
$t99 = $t98;
if ($t99) { break 6; }
$t100 = C716::f716($l8, $l10, 1217807, 16);
$t101 = $t100;
if ($t101) { break 4; }
$t102 = C716::f716($l8, $l10, 1217823, 21);
$t103 = $t102;
if ($t103) { break 3; }
do {
$t104 = C716::f716($l8, $l10, 1205716, 7);
$t105 = ($t104 === 0);
if ($t105) { break 1; }
$l1 = 2147483686;
break 8;
} while (false);
do {
$t106 = C716::f716($l8, $l10, 1218503, 7);
$t107 = ($t106 === 0);
if ($t107) { break 1; }
$l1 = 2147483687;
break 8;
} while (false);
do {
$t108 = C716::f716($l8, $l10, 1218510, 13);
$t109 = ($t108 === 0);
if ($t109) { break 1; }
$l1 = 2147483688;
break 8;
} while (false);
do {
$t110 = C716::f716($l8, $l10, 1215245, 5);
$t111 = ($t110 === 0);
if ($t111) { break 1; }
$l1 = 2147483689;
break 8;
} while (false);
do {
$t112 = C716::f716($l8, $l10, 1218523, 5);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$l1 = 2147483690;
break 8;
} while (false);
do {
$t114 = C716::f716($l8, $l10, 1218528, 7);
$t115 = ($t114 === 0);
if ($t115) { break 1; }
$l1 = 2147483691;
break 8;
} while (false);
do {
$t116 = C716::f716($l8, $l10, 1218535, 8);
$t117 = ($t116 === 0);
if ($t117) { break 1; }
$l1 = 2147483692;
break 8;
} while (false);
do {
$t118 = C716::f716($l8, $l10, 1218543, 12);
$t119 = ($t118 === 0);
if ($t119) { break 1; }
$l1 = 2147483693;
break 8;
} while (false);
do {
$t120 = C716::f716($l8, $l10, 1218555, 8);
$t121 = ($t120 === 0);
if ($t121) { break 1; }
$l1 = 2147483694;
break 8;
} while (false);
do {
$t122 = C716::f716($l8, $l10, 1218563, 8);
$t123 = ($t122 === 0);
if ($t123) { break 1; }
$l1 = 2147483695;
break 8;
} while (false);
do {
$t124 = C716::f716($l8, $l10, 1218571, 10);
$t125 = ($t124 === 0);
if ($t125) { break 1; }
$l1 = 2147483696;
break 8;
} while (false);
do {
$t126 = C716::f716($l8, $l10, 1218581, 12);
$t127 = ($t126 === 0);
if ($t127) { break 1; }
$l1 = 2147483697;
break 8;
} while (false);
$l1 = 2147483698;
$t128 = C716::f716($l8, $l10, 1218593, 8);
$t129 = $t128;
if ($t129) { break 6; }
$l9 = 16;
$t130 = C716::f716($l8, $l10, 1218601, 16);
$t131 = $t130;
if ($t131) { break 5; }
$t132 = C716::f716($l8, $l10, 1218617, 11);
$t133 = $t132;
if ($t133) { break 8; }
do {
$t134 = C716::f716($l8, $l10, 1218628, 22);
$t135 = ($t134 === 0);
if ($t135) { break 1; }
$l1 = 2147483699;
break 8;
} while (false);
$l1 = 2147483704;
do {
$t136 = C716::f716($l8, $l10, 1209041, 10);
$t137 = ($t136 === 0);
if ($t137) { break 1; }
$l9 = 0;
break 9;
} while (false);
$t138 = C716::f716($l8, $l10, 1209051, 8);
$t139 = $t138;
if ($t139) { break 6; }
$t140 = C716::f716($l8, $l10, 1218650, 9);
$t141 = $t140;
if ($t141) { break 5; }
do {
$t142 = C716::f716($l8, $l10, 1218659, 9);
$t143 = ($t142 === 0);
if ($t143) { break 1; }
$l9 = 3;
break 9;
} while (false);
$l9 = 5;
$t144 = C716::f716($l8, $l10, 1206328, 5);
$t145 = $t144;
if ($t145) { break 4; }
$t146 = C716::f716($l8, $l10, 1206333, 3);
$t147 = $t146;
if ($t147) { break 8; }
do {
$t148 = C716::f716($l8, $l10, 1218668, 13);
$t149 = ($t148 === 0);
if ($t149) { break 1; }
$l9 = 6;
break 9;
} while (false);
do {
$t150 = C716::f716($l8, $l10, 1218681, 13);
$t151 = ($t150 === 0);
if ($t151) { break 1; }
$l9 = 7;
break 9;
} while (false);
$l9 = 9;
$t152 = C716::f716($l8, $l10, 1218694, 9);
$t153 = $t152;
if ($t153) { break 3; }
$t154 = C716::f716($l8, $l10, 1218703, 14);
$t155 = $t154;
if ($t155) { break 8; }
do {
$t156 = C716::f716($l8, $l10, 1218717, 15);
$t157 = ($t156 === 0);
if ($t157) { break 1; }
$l9 = 10;
break 9;
} while (false);
do {
$t158 = C716::f716($l8, $l10, 1209009, 5);
$t159 = $t158;
if ($t159) { break 1; }
$t160 = C716::f716($l8, $l10, 1206423, 6);
$t161 = ($t160 === 0);
if ($t161) { break 2; }
$t162 = $l7 + 45; if ($t162 < 0 || $t162 + 1 > $__astroCompiler_N) __oob($t162);
$t163 = ((ord($__astroCompiler_M[$t162])) === 2);
if ($t163) { break 2; }
break 3;
} while (false);
$t164 = $l7 + 45; if ($t164 < 0 || $t164 + 1 > $__astroCompiler_N) __oob($t164);
$t165 = ((ord($__astroCompiler_M[$t164])) !== 2);
if ($t165) { break 2; }
} while (false);
$l1 = $l4;
$l8 = $l5;
do {
$t166 = ($l5 !== 4294967295);
if ($t166) { break 1; }
$t167 = $l4 + 8; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l8 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = $l4 + 4; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$l1 = unpack('V', $__astroCompiler_M, $t168)[1];
} while (false);
do {
$t169 = C7387::f7387($l1, $l8, 45);
$t170 = $t169;
if ($t170) { break 1; }
C7514::f7514(($l6 + 8) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
$t171 = $l6 + 100; $t172 = 12; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l6 + 8; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
$t174 = $l6 + 104; $t175 = unpack('P', $__astroCompiler_M, $t173)[1]; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
__st64($__astroCompiler_M, $t174, $t175);
C9025::f9025(($l6 + 64) & 0xFFFFFFFF, ($l6 + 100) & 0xFFFFFFFF);
$t176 = $l6 + 96; $t177 = $l3; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$__astroCompiler_M[$t176] = chr($t177 & 255); $__astroCompiler_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroCompiler_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroCompiler_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l6 + 92; $t179 = $l2; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
C8970::f8970($l7, ($l6 + 64) & 0xFFFFFFFF);
} while (false);
C9217::f9217($l6, $l4, $l5);
$t180 = $l6; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 8; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
$t183 = $l0; $t184 = -9223371787746672642; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
__st64($__astroCompiler_M, $t183, $t184);
break 8;
} while (false);
C7514::f7514(($l6 + 16) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
$t185 = $l6 + 100; $t186 = 13; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l6 + 16; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
$t188 = $l6 + 104; $t189 = unpack('P', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
__st64($__astroCompiler_M, $t188, $t189);
C9025::f9025(($l6 + 64) & 0xFFFFFFFF, ($l6 + 100) & 0xFFFFFFFF);
$t190 = $l6 + 96; $t191 = $l3; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$__astroCompiler_M[$t190] = chr($t191 & 255); $__astroCompiler_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroCompiler_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroCompiler_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l6 + 92; $t193 = $l2; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l6 + 64) & 0xFFFFFFFF, 36);
C305::f305(($l6 + 32) & 0xFFFFFFFF);
break 7;
} while (false);
$l9 = 8;
break 5;
} while (false);
$l9 = 4;
break 4;
} while (false);
$l9 = 2;
break 3;
} while (false);
$l9 = 1;
break 2;
} while (false);
} while (false);
$t194 = $l0 + 8; $t195 = $l9; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l0 + 4; $t197 = $l1; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l0; $t199 = 4294967294; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255); $__astroCompiler_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroCompiler_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroCompiler_M[$t198 + 3] = chr(($t199 >> 24) & 255);
C305::f305(($l6 + 32) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l6 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
