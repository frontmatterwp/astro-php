<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9962 {
public static function f9962($l0, $l1) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l2 = ($__astroCompiler_G0 - 224) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 88; $t1 = 4294967294; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 120; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l3 = ((($l2 + 16) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l4 = ((($l2 + 52) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l5 = ($l2 + 160) & 0xFFFFFFFF;
$l6 = ($l2 + 152) & 0xFFFFFFFF;
$l7 = ((($l2 + 180) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l8 = ((($l2 + 132) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l9 = 4294967294;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = (int)(($l9 !== 4294967294));
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t4 = $l10;
if ($t4) { break 1; }
$t5 = $l1 + 5; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l11 = ord($__astroCompiler_M[$t5]);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l9 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l9 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l12 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l9 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l13 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l9 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l14 = unpack('V', $__astroCompiler_M, $t9)[1];
C9100::f9100(($l2 + 180) & 0xFFFFFFFF, $l1);
$t10 = $l2 + 184; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l15 = unpack('P', $__astroCompiler_M, $t10)[1];
do {
do {
do {
do {
$t11 = $l2 + 180; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l9 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l9 === 4294967294);
if ($t12) { break 1; }
$t13 = $l7 + 16; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l8 + 16; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l7 + 8; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l8 + 8; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l7; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l8; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2 + 136; $t23 = $l15; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l2 + 132; $t25 = $l9; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
break 2;
} while (false);
$t26 = $l2 + 168; $t27 = $l15; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
C9100::f9100(($l2 + 180) & 0xFFFFFFFF, $l1);
$t28 = $l2 + 184; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$l16 = unpack('P', $__astroCompiler_M, $t28)[1];
$t29 = $l2 + 180; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l9 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = ($l9 === 4294967294);
if ($t30) { break 2; }
$t31 = $l7 + 16; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l8 + 16; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l7 + 8; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l8 + 8; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l7; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l8; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l2 + 136; $t41 = $l16; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l2 + 132; $t43 = $l9; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
C9478::f9478(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$t44 = $l1 + 5; $t45 = $l11; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = $l1; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l9 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l9 + 28; $t48 = $l12; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l9 + 24; $t50 = $l13; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l9 + 20; $t52 = $l14; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
break 2;
} while (false);
C8420::f8420(($l2 + 180) & 0xFFFFFFFF, $l1);
$t53 = $l2 + 216; $t54 = 0; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
C9835::f9835($l6, ($l2 + 180) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF);
C8420::f8420(($l2 + 180) & 0xFFFFFFFF, $l1);
$t55 = $l2 + 216; $t56 = 0; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
C9835::f9835($l5, ($l2 + 180) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF);
$t57 = $l2 + 144; $t58 = $l16; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l2 + 136; $t60 = $l15; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l2 + 132; $t62 = 4294967294; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 16) & 0xFFFFFFFF, ($l2 + 132) & 0xFFFFFFFF, 36);
do {
$t63 = $l2 + 16; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = ((unpack('V', $__astroCompiler_M, $t63)[1]) !== 4294967294);
if ($t64) { break 1; }
C9326::f9326(($l2 + 88) & 0xFFFFFFFF);
$t65 = $l3 + 24; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l2 + 112; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l3 + 16; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l2 + 104; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l3 + 8; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l2 + 96; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$l15 = unpack('P', $__astroCompiler_M, $t74)[1];
$t75 = $l2 + 88; $t76 = $l15; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$l9 = ($l15 & 0xFFFFFFFF);
continue 4;
} while (false);
C9488::f9488(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t77 = $l2 + 120; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = ((ord($__astroCompiler_M[$t77])) !== 255);
if ($t78) { break 3; }
C9090::f9090(($l2 + 52) & 0xFFFFFFFF, $l1);
do {
$t79 = $l2 + 52; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = ((unpack('V', $__astroCompiler_M, $t79)[1]) !== 4294967294);
if ($t80) { break 1; }
C8879::f8879(($l2 + 120) & 0xFFFFFFFF);
$t81 = $l4 + 8; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l2 + 128; $t83 = unpack('V', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l2 + 120; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
continue 2;
} while (false);
break;
}
break;
}
C7439::f7439(($l2 + 52) & 0xFFFFFFFF);
} while (false);
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t87 = $l2 + 180; $t88 = 158913789951; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l2 + 8; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l2 + 208; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
C7407::f7407(($l2 + 132) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF);
$t92 = $l2 + 136; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$l15 = unpack('P', $__astroCompiler_M, $t92)[1];
$t93 = $l2 + 144; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$l16 = unpack('P', $__astroCompiler_M, $t93)[1];
$t94 = $l2 + 152; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$l17 = unpack('P', $__astroCompiler_M, $t94)[1];
$t95 = $l2 + 160; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$l18 = unpack('P', $__astroCompiler_M, $t95)[1];
do {
do {
$t96 = $l2 + 132; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l1 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = ($l1 === 4294967294);
if ($t97) { break 1; }
$t98 = $l0 + 32; $t99 = $l18; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l0 + 4; $t101 = $l1; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0; $t103 = 4294967294; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
C8879::f8879(($l2 + 120) & 0xFFFFFFFF);
break 2;
} while (false);
$t104 = $l2 + 180; $t105 = 0; if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255);
C10446::f10446(($l0 + 32) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF);
$t106 = $l0; $t107 = $l15; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$l15 = $l16;
$l16 = $l17;
$l17 = $l18;
} while (false);
$t108 = $l0 + 24; $t109 = $l17; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l0 + 16; $t111 = $l16; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l0 + 8; $t113 = $l15; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$__astroCompiler_G0 = ($l2 + 224) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
