<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C596 {
public static function f596($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 256) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l2 + 184; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
$t2 = $l3 + 28; $t3 = 4294967295; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
break 2;
} while (false);
C8917::f8917(($l3 + 16) & 0xFFFFFFFF, $l2);
$t4 = $l3 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C10428::f10428(($l3 + 28) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
} while (false);
C8874::f8874(($l3 + 180) & 0xFFFFFFFF, $l2, 1081683, 8);
do {
do {
do {
$t6 = $l3 + 180; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l4 !== 4294967294);
if ($t7) { break 1; }
do {
$t8 = $l3 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 4294967295);
if ($t9) { break 1; }
__copy($__astroCompiler_M, ($l3 + 104) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF, 76);
do {
$t10 = $l3 + 120; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 124; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C8916::f8916(unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1], $l2);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = $l0 + 20; $t15 = 2147483648; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C308::f308(($l3 + 104) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$l4 = ($l2 + 184) & 0xFFFFFFFF;
$t18 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) === 4294967295);
if ($t19) { break 1; }
__copy($__astroCompiler_M, ($l3 + 180) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, 76);
C620::f620($l4, ($l3 + 180) & 0xFFFFFFFF);
break 4;
} while (false);
C308::f308(($l3 + 104) & 0xFFFFFFFF);
break 3;
} while (false);
C244::f244(($l3 + 8) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
$t20 = $l3 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l3 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = C8916::f8916(unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1], $l2);
$t23 = ($t22 === 0);
if ($t23) { break 2; }
$t24 = $l0 + 20; $t25 = 2147483648; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = 4294967295; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 3;
} while (false);
$t28 = $l3 + 208; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 28; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 200; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 20; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l3 + 192; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 12; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l3 + 184; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 4; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l0; $t41 = $l4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 28; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ((unpack('V', $__astroCompiler_M, $t42)[1]) === 4294967295);
if ($t43) { break 2; }
C308::f308(($l3 + 28) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t44 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l4 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = ($l4 === 2);
if ($t45) { break 1; }
C8874::f8874(($l3 + 180) & 0xFFFFFFFF, $l2, 1081691, 6);
do {
$t46 = $l3 + 180; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l5 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = ($l5 === 4294967294);
if ($t47) { break 1; }
$t48 = $l3 + 208; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 28; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l3 + 200; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 20; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l3 + 192; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 12; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l3 + 184; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 4; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l0; $t61 = $l5; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
break 3;
} while (false);
$t62 = ($l4 !== 1);
if ($t62) { break 1; }
C7486::f7486(($l3 + 180) & 0xFFFFFFFF, $l2, 40);
do {
$t63 = $l3 + 180; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l4 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = ($l4 === 4294967294);
if ($t64) { break 1; }
$t65 = $l3 + 208; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 28; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 200; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 20; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l3 + 192; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 12; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 184; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 4; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l0; $t78 = $l4; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
break 3;
} while (false);
C621::f621(($l3 + 180) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t79 = $l3 + 180; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l4 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = ($l4 === 4294967294);
if ($t80) { break 1; }
$t81 = $l3 + 208; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 28; $t83 = unpack('V', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l3 + 200; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 20; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l3 + 192; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 12; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l3 + 184; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 4; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l0; $t94 = $l4; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
break 3;
} while (false);
C7486::f7486(($l3 + 180) & 0xFFFFFFFF, $l2, 41);
$t95 = $l3 + 180; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l4 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = ($l4 === 4294967294);
if ($t96) { break 1; }
$t97 = $l3 + 208; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 28; $t99 = unpack('V', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 200; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 20; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l3 + 192; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 12; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l3 + 184; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 4; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l0; $t110 = $l4; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
break 2;
} while (false);
do {
$t111 = $l1 + 16; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l4 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = ($l4 === 4294967295);
if ($t112) { break 1; }
C8874::f8874(($l3 + 180) & 0xFFFFFFFF, $l2, 1081697, 9);
do {
$t113 = $l3 + 180; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l5 = unpack('V', $__astroCompiler_M, $t113)[1];
$t114 = ($l5 === 4294967294);
if ($t114) { break 1; }
$t115 = $l3 + 208; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$t116 = $l0 + 28; $t117 = unpack('V', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l3 + 200; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 20; $t120 = unpack('P', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
__st64($__astroCompiler_M, $t119, $t120);
$t121 = $l3 + 192; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l0 + 12; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
$t124 = $l3 + 184; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 4; $t126 = unpack('P', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l0; $t128 = $l5; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
break 3;
} while (false);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
do {
$t129 = ($l4 < 352);
if ($t129) { break 1; }
C7486::f7486(($l3 + 180) & 0xFFFFFFFF, $l2, 40);
do {
$t130 = $l3 + 180; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l4 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = ($l4 === 4294967294);
if ($t131) { break 1; }
$t132 = $l3 + 208; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$t133 = $l0 + 28; $t134 = unpack('V', $__astroCompiler_M, $t132)[1]; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l3 + 200; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
$t136 = $l0 + 20; $t137 = unpack('P', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
$t138 = $l3 + 192; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
$t139 = $l0 + 12; $t140 = unpack('P', $__astroCompiler_M, $t138)[1]; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
__st64($__astroCompiler_M, $t139, $t140);
$t141 = $l3 + 184; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
$t142 = $l0 + 4; $t143 = unpack('P', $__astroCompiler_M, $t141)[1]; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
$t144 = $l0; $t145 = $l4; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
break 4;
} while (false);
C7485::f7485(($l3 + 180) & 0xFFFFFFFF, $l5, $l2);
do {
$t146 = $l3 + 180; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$l4 = unpack('V', $__astroCompiler_M, $t146)[1];
$t147 = ($l4 === 4294967294);
if ($t147) { break 1; }
$t148 = $l3 + 208; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 28; $t150 = unpack('V', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l3 + 200; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l0 + 20; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l3 + 192; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l0 + 12; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
$t157 = $l3 + 184; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
$t158 = $l0 + 4; $t159 = unpack('P', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
$t160 = $l0; $t161 = $l4; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255); $__astroCompiler_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroCompiler_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroCompiler_M[$t160 + 3] = chr(($t161 >> 24) & 255);
break 4;
} while (false);
C7486::f7486(($l3 + 180) & 0xFFFFFFFF, $l2, 41);
$t162 = $l3 + 180; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$l4 = unpack('V', $__astroCompiler_M, $t162)[1];
$t163 = ($l4 === 4294967294);
if ($t163) { break 2; }
$t164 = $l3 + 208; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$t165 = $l0 + 28; $t166 = unpack('V', $__astroCompiler_M, $t164)[1]; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l3 + 200; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
$t168 = $l0 + 20; $t169 = unpack('P', $__astroCompiler_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
__st64($__astroCompiler_M, $t168, $t169);
$t170 = $l3 + 192; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
$t171 = $l0 + 12; $t172 = unpack('P', $__astroCompiler_M, $t170)[1]; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
__st64($__astroCompiler_M, $t171, $t172);
$t173 = $l3 + 184; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
$t174 = $l0 + 4; $t175 = unpack('P', $__astroCompiler_M, $t173)[1]; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
__st64($__astroCompiler_M, $t174, $t175);
$t176 = $l0; $t177 = $l4; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$__astroCompiler_M[$t176] = chr($t177 & 255); $__astroCompiler_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroCompiler_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroCompiler_M[$t176 + 3] = chr(($t177 >> 24) & 255);
break 3;
} while (false);
C7485::f7485(($l3 + 180) & 0xFFFFFFFF, $l5, $l2);
$t178 = $l3 + 180; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$l4 = unpack('V', $__astroCompiler_M, $t178)[1];
$t179 = ($l4 === 4294967294);
if ($t179) { break 1; }
$t180 = $l3 + 208; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 28; $t182 = unpack('V', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l3 + 200; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
$t184 = $l0 + 20; $t185 = unpack('P', $__astroCompiler_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
__st64($__astroCompiler_M, $t184, $t185);
$t186 = $l3 + 192; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
$t187 = $l0 + 12; $t188 = unpack('P', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
__st64($__astroCompiler_M, $t187, $t188);
$t189 = $l3 + 184; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
$t190 = $l0 + 4; $t191 = unpack('P', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__st64($__astroCompiler_M, $t190, $t191);
$t192 = $l0; $t193 = $l4; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
break 2;
} while (false);
do {
$t194 = $l1 + 44; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$t195 = ((unpack('V', $__astroCompiler_M, $t194)[1]) === 0);
if ($t195) { break 1; }
C7486::f7486(($l3 + 180) & 0xFFFFFFFF, $l2, 32);
do {
$t196 = $l3 + 180; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$l4 = unpack('V', $__astroCompiler_M, $t196)[1];
$t197 = ($l4 === 4294967294);
if ($t197) { break 1; }
$t198 = $l3 + 208; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$t199 = $l0 + 28; $t200 = unpack('V', $__astroCompiler_M, $t198)[1]; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255); $__astroCompiler_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroCompiler_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroCompiler_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l3 + 200; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
$t202 = $l0 + 20; $t203 = unpack('P', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
__st64($__astroCompiler_M, $t202, $t203);
$t204 = $l3 + 192; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
$t205 = $l0 + 12; $t206 = unpack('P', $__astroCompiler_M, $t204)[1]; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
__st64($__astroCompiler_M, $t205, $t206);
$t207 = $l3 + 184; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
$t208 = $l0 + 4; $t209 = unpack('P', $__astroCompiler_M, $t207)[1]; if ($t208 < 0 || $t208 + 8 > $__astroCompiler_N) __oob($t208);
__st64($__astroCompiler_M, $t208, $t209);
$t210 = $l0; $t211 = $l4; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
break 3;
} while (false);
C10320::f10320(($l3 + 180) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF, $l2);
$t212 = $l3 + 180; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$l1 = unpack('V', $__astroCompiler_M, $t212)[1];
$t213 = ($l1 === 4294967294);
if ($t213) { break 1; }
$t214 = $l3 + 208; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$t215 = $l0 + 28; $t216 = unpack('V', $__astroCompiler_M, $t214)[1]; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255); $__astroCompiler_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroCompiler_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroCompiler_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$t217 = $l3 + 200; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
$t218 = $l0 + 20; $t219 = unpack('P', $__astroCompiler_M, $t217)[1]; if ($t218 < 0 || $t218 + 8 > $__astroCompiler_N) __oob($t218);
__st64($__astroCompiler_M, $t218, $t219);
$t220 = $l3 + 192; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
$t221 = $l0 + 12; $t222 = unpack('P', $__astroCompiler_M, $t220)[1]; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
__st64($__astroCompiler_M, $t221, $t222);
$t223 = $l3 + 184; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
$t224 = $l0 + 4; $t225 = unpack('P', $__astroCompiler_M, $t223)[1]; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
__st64($__astroCompiler_M, $t224, $t225);
$t226 = $l0; $t227 = $l1; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$__astroCompiler_M[$t226] = chr($t227 & 255); $__astroCompiler_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroCompiler_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroCompiler_M[$t226 + 3] = chr(($t227 >> 24) & 255);
break 2;
} while (false);
C8874::f8874($l0, $l2, 1081706, 1);
} while (false);
$__astroCompiler_G0 = ($l3 + 256) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
