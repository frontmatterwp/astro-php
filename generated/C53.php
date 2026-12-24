<?php
namespace AstroPHP\Internal\Generated;
final class C53 {
public static function f53($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroPHP_G0 - 960) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
$t0 = ($l1 >= 33);
if ($t0) { break 1; }
$l1 = $l1;
$l0 = $l0;
break 2;
} while (false);
do {
do {
do {
do {
$t1 = $l3;
if ($t1) { break 1; }
$l6 = $l0;
$l7 = $l1;
break 2;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l2 = $l2;
$l8 = $l1;
$l1 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$l9 = $l3;
$l1 = $l1;
$l3 = $l8;
$l6 = $l3 >> (3 & 31);
$l0 = ($l1 + (__mul32($l6, 140))) & 0xFFFFFFFF;
$l8 = ($l1 + (__mul32($l6, 80))) & 0xFFFFFFFF;
do {
do {
$t2 = ($l3 < 64);
if ($t2) { break 1; }
$t3 = C54::f54($l1, $l8, $l0, $l6, $l4);
$l6 = $t3;
break 2;
} while (false);
$l6 = $l1;
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l10 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l8 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l11 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l8 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l12 = unpack('V', $__astroPHP_M, $t7)[1];
$l13 = (($l7 === $l12)) ? ((int)(($l10 < $l11))) : ((int)(($l7 < $l12)));
$t8 = $l0 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l14 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (int)(($l10 < $l14));
$l10 = unpack('V', $__astroPHP_M, $t9)[1];
$t11 = ($l13 !== ((($l7 === $l10)) ? $t10 : ((int)(($l7 < $l10)))));
if ($t11) { break 1; }
$l6 = ($l13 ^ ((($l12 === $l10)) ? ((int)(($l11 < $l14))) : ((int)(($l12 < $l10))))) ? $l0 : $l8;
} while (false);
$l8 = ($l6 - $l1) & 0xFFFFFFFF;
do {
do {
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$t13 = $l2 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l0 = ($l1 + $l8) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l7 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = (($l6 === $l7)) ? ((int)(((unpack('V', $__astroPHP_M, $t13)[1]) < (unpack('V', $__astroPHP_M, $t14)[1])))) : ((int)(($l6 < $l7)));
if ($t17) { break 1; }
$t18 = $l1 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l5 + 16; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l5 + 8; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l1; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l5; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l0 + 16; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l2 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l15 = unpack('P', $__astroPHP_M, $t28)[1];
$t29 = $l0; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l1; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l1 + 8; $t33 = $l15; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l1 + 16; $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l5 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l0 + 16; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l5 + 8; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l0 + 8; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l5; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l0; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = C59::f59(($l1 + 20) & 0xFFFFFFFF, ($l3 + 4294967295) & 0xFFFFFFFF, $l1, $l1);
$l2 = $t45;
$t46 = ($l2 >= $l3);
if ($t46) { break 6; }
$t47 = $l1 + 16; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l5 + 16; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 8; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l5 + 8; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l1; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l5; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$l0 = ($l1 + (__mul32($l2, 20))) & 0xFFFFFFFF;
$t56 = $l0 + 16; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l8 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l0 + 8; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l15 = unpack('P', $__astroPHP_M, $t57)[1];
$t58 = $l0; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l1; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l1 + 8; $t62 = $l15; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l1 + 16; $t64 = $l8; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l5 + 16; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l0 + 16; $t67 = unpack('V', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l5 + 8; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l0 + 8; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l5; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = $l0; $t73 = unpack('P', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$l1 = 0;
$l3 = (($l2 ^ 4294967295) + $l3) & 0xFFFFFFFF;
$l0 = ($l0 + 20) & 0xFFFFFFFF;
break 2;
} while (false);
$t74 = $l1 + 16; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l5 + 16; $t76 = unpack('V', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 8; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l5 + 8; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l1; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l5; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$l0 = ($l1 + $l8) & 0xFFFFFFFF;
$t83 = $l0 + 16; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l8 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l0 + 8; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$l15 = unpack('P', $__astroPHP_M, $t84)[1];
$t85 = $l0; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$t86 = $l1; $t87 = unpack('P', $__astroPHP_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
$t88 = $l1 + 8; $t89 = $l15; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l1 + 16; $t91 = $l8; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l5 + 16; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = $l0 + 16; $t94 = unpack('V', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l5 + 8; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
$t96 = $l0 + 8; $t97 = unpack('P', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
__st64($__astroPHP_M, $t96, $t97);
$t98 = $l5; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$t99 = $l0; $t100 = unpack('P', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
__st64($__astroPHP_M, $t99, $t100);
$t101 = C60::f60(($l1 + 20) & 0xFFFFFFFF, ($l3 + 4294967295) & 0xFFFFFFFF, $l1, $l1);
$l8 = $t101;
$t102 = ($l8 >= $l3);
if ($t102) { break 5; }
$t103 = $l1 + 16; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = $l5 + 16; $t105 = unpack('V', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 8; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l5 + 8; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l1; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$t110 = $l5; $t111 = unpack('P', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$l0 = ($l1 + (__mul32($l8, 20))) & 0xFFFFFFFF;
$t112 = $l0 + 16; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l6 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = $l0 + 8; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
$l15 = unpack('P', $__astroPHP_M, $t113)[1];
$t114 = $l0; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
$t115 = $l1; $t116 = unpack('P', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
__st64($__astroPHP_M, $t115, $t116);
$t117 = $l1 + 8; $t118 = $l15; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
$t119 = $l1 + 16; $t120 = $l6; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l5 + 16; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$t122 = $l0 + 16; $t123 = unpack('V', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l5 + 8; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
$t125 = $l0 + 8; $t126 = unpack('P', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
__st64($__astroPHP_M, $t125, $t126);
$t127 = $l5; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$t128 = $l0; $t129 = unpack('P', $__astroPHP_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
__st64($__astroPHP_M, $t128, $t129);
C53::f53($l1, $l8, $l2, $l9, $l4);
$l1 = $l0;
$l3 = ($l3 + ($l8 ^ 4294967295)) & 0xFFFFFFFF;
$l0 = ($l0 + 20) & 0xFFFFFFFF;
} while (false);
$l0 = $l0;
$l2 = $l1;
$l1 = $l3;
$t130 = ($l1 < 33);
if ($t130) { break 3; }
$l6 = $l0;
$l7 = $l1;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l3 = $l9;
$l2 = $l2;
$l8 = $l1;
$l1 = $l0;
$t131 = ($l9 !== 4294967295);
if ($t131) { continue 1; }
break;
}
} while (false);
C58::f58($l6, $l7, $l1);
break 4;
} while (false);
$l1 = $l1;
$l0 = $l0;
break 2;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C55::f55($l0, $l1, $l5, 48, $l1);
} while (false);
$__astroPHP_G0 = ($l5 + 960) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
