<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9924 {
public static function f9924($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l6 = ($__astroCompiler_G0 - 288) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 20; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 16; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$l8 = $l2;
$l9 = $l3;
do {
$t5 = ($l3 !== 4294967295);
if ($t5) { break 1; }
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l9 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('V', $__astroCompiler_M, $t7)[1];
} while (false);
$t8 = $l4 + 5; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l10 = ord($__astroCompiler_M[$t8]);
$t9 = $l7 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l11 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l7 + 24; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l12 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l7 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l13 = unpack('V', $__astroCompiler_M, $t11)[1];
C7513::f7513(($l6 + 8) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF, 13, $l8, $l9);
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
$t12 = $l6 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$l8 = ($l7) ? $l7 : 1198568;
$t13 = $l6 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = ($l7) ? (unpack('V', $__astroCompiler_M, $t13)[1]) : 1;
$t14 = C716::f716($l8, $l7, 1218908, 3);
$t15 = $t14;
if ($t15) { break 1; }
$t16 = C716::f716($l8, $l7, 1201962, 11);
$t17 = $t16;
if ($t17) { break 6; }
$t18 = C716::f716($l8, $l7, 1201930, 11);
$t19 = $t18;
if ($t19) { break 5; }
$t20 = C716::f716($l8, $l7, 1201973, 10);
$t21 = $t20;
if ($t21) { break 4; }
$t22 = C716::f716($l8, $l7, 1201950, 12);
$t23 = $t22;
if ($t23) { break 3; }
$t24 = C716::f716($l8, $l7, 1218911, 13);
$t25 = $t24;
if ($t25) { break 2; }
break 18;
} while (false);
C9793::f9793($l6, 1, 4, 40);
$t26 = $l6 + 252; $t27 = 0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l6; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l6 + 244; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9028::f9028($l4);
C10002::f10002(($l6 + 184) & 0xFFFFFFFF, $l4, 16, 0, $l6);
$t31 = $l6 + 184; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = ((unpack('V', $__astroCompiler_M, $t31)[1]) === 4294967293);
if ($t32) { break 7; }
do {
$t33 = $l6 + 252; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l6 + 244; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = ($l7 !== (unpack('V', $__astroCompiler_M, $t34)[1]));
if ($t35) { break 1; }
C10748::f10748(($l6 + 244) & 0xFFFFFFFF);
} while (false);
$t36 = $l6 + 248; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t36)[1]) + (__mul32($l7, 40))) & 0xFFFFFFFF, ($l6 + 184) & 0xFFFFFFFF, 40);
$t37 = $l6 + 252; $t38 = ($l7 + 1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
C11460::f11460(($l6 + 256) & 0xFFFFFFFF, $l4);
do {
$t39 = $l6 + 256; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = ((unpack('V', $__astroCompiler_M, $t39)[1]) === 4294967295);
if ($t40) { break 1; }
$t41 = $l6 + 252; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l6 + 160; $t43 = unpack('V', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l6 + 244; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l6 + 152; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
C7422::f7422(($l6 + 256) & 0xFFFFFFFF);
break 9;
} while (false);
do {
$t47 = $l6 + 260; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = (unpack('V', $__astroCompiler_M, $t47)[1]); if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = ((unpack('V', $__astroCompiler_M, $t48)[1]) !== 16);
if ($t49) { break 1; }
C7422::f7422(($l6 + 256) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C11753::f11753(1204335, 40, 1204376);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C10969::f10969(($l6 + 184) & 0xFFFFFFFF, $l4);
$t50 = $l6 + 184; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = ((unpack('V', $__astroCompiler_M, $t50)[1]) === 4294967294);
if ($t51) { break 12; }
break 15;
} while (false);
C10944::f10944(($l6 + 112) & 0xFFFFFFFF, $l4);
$t52 = $l6 + 112; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = ((unpack('V', $__astroCompiler_M, $t52)[1]) === 4294967294);
if ($t53) { break 10; }
C7435::f7435(($l6 + 112) & 0xFFFFFFFF);
break 15;
} while (false);
C11217::f11217(($l6 + 76) & 0xFFFFFFFF, $l4);
$t54 = $l6 + 76; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('V', $__astroCompiler_M, $t54)[1]) === 4294967294);
if ($t55) { break 8; }
C7435::f7435(($l6 + 76) & 0xFFFFFFFF);
break 14;
} while (false);
C10942::f10942(($l6 + 40) & 0xFFFFFFFF, $l4);
$t56 = $l6 + 40; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = ((unpack('V', $__astroCompiler_M, $t56)[1]) === 4294967294);
if ($t57) { break 6; }
C7435::f7435(($l6 + 40) & 0xFFFFFFFF);
break 13;
} while (false);
C9887::f9887(($l6 + 184) & 0xFFFFFFFF, $l4);
$t58 = $l6 + 184; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = ((unpack('V', $__astroCompiler_M, $t58)[1]) === 4294967294);
if ($t59) { break 4; }
C9406::f9406(($l6 + 184) & 0xFFFFFFFF);
break 12;
} while (false);
__copy($__astroCompiler_M, ($l6 + 148) & 0xFFFFFFFF, ($l6 + 188) & 0xFFFFFFFF, 36);
C9362::f9362(($l6 + 244) & 0xFFFFFFFF);
$t60 = $l6 + 148; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = ((unpack('V', $__astroCompiler_M, $t60)[1]) !== 4294967294);
if ($t61) { break 2; }
} while (false);
$t62 = $l6 + 160; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 16; $t64 = unpack('V', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l6 + 152; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 8; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l0; $t69 = 12884901886; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
break 7;
} while (false);
C9361::f9361(($l6 + 148) & 0xFFFFFFFF);
break 9;
} while (false);
$t70 = $l6 + 188; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$l14 = unpack('P', $__astroCompiler_M, $t70)[1];
$t71 = $l6 + 256; $t72 = $l14; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
C9721::f9721(($l6 + 148) & 0xFFFFFFFF, $l4);
$t73 = $l6 + 148; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l7 = unpack('V', $__astroCompiler_M, $t73)[1];
C7422::f7422(($l6 + 148) & 0xFFFFFFFF);
do {
$t74 = ($l7 === 4294967295);
if ($t74) { break 1; }
C8980::f8980(($l6 + 256) & 0xFFFFFFFF);
break 9;
} while (false);
$t75 = $l0 + 8; $t76 = $l14; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l0; $t78 = 17179869182; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
break 5;
} while (false);
C9721::f9721(($l6 + 184) & 0xFFFFFFFF, $l4);
$t79 = $l6 + 184; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l7 = unpack('V', $__astroCompiler_M, $t79)[1];
C7422::f7422(($l6 + 184) & 0xFFFFFFFF);
$t80 = ($l7 !== 4294967295);
if ($t80) { break 7; }
$t81 = $l6 + 52; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 16; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l6 + 44; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 8; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l0; $t88 = 25769803774; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
C7435::f7435(($l6 + 40) & 0xFFFFFFFF);
break 4;
} while (false);
C9721::f9721(($l6 + 184) & 0xFFFFFFFF, $l4);
$t89 = $l6 + 184; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l7 = unpack('V', $__astroCompiler_M, $t89)[1];
C7422::f7422(($l6 + 184) & 0xFFFFFFFF);
$t90 = ($l7 !== 4294967295);
if ($t90) { break 6; }
$t91 = $l6 + 88; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 16; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l6 + 80; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 8; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l0; $t98 = 21474836478; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
C7435::f7435(($l6 + 76) & 0xFFFFFFFF);
break 3;
} while (false);
C9721::f9721(($l6 + 184) & 0xFFFFFFFF, $l4);
$t99 = $l6 + 184; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l7 = unpack('V', $__astroCompiler_M, $t99)[1];
C7422::f7422(($l6 + 184) & 0xFFFFFFFF);
$t100 = ($l7 !== 4294967295);
if ($t100) { break 5; }
$t101 = $l6 + 124; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 16; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l6 + 116; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 8; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = $l0; $t108 = 30064771070; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
C7435::f7435(($l6 + 112) & 0xFFFFFFFF);
break 2;
} while (false);
$t109 = $l6 + 196; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$t110 = $l6 + 264; $t111 = unpack('V', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l6 + 188; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l6 + 256; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
C9721::f9721(($l6 + 148) & 0xFFFFFFFF, $l4);
$t115 = $l6 + 148; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l7 = unpack('V', $__astroCompiler_M, $t115)[1];
C7422::f7422(($l6 + 148) & 0xFFFFFFFF);
$t116 = ($l7 !== 4294967295);
if ($t116) { break 2; }
$t117 = $l6 + 264; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 16; $t119 = unpack('V', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l6 + 256; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 8; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
$t123 = $l0; $t124 = 34359738366; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l6 + 184; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$t126 = ((unpack('V', $__astroCompiler_M, $t125)[1]) === 4294967294);
if ($t126) { break 1; }
C9360::f9360(($l6 + 184) & 0xFFFFFFFF);
} while (false);
C305::f305(($l6 + 16) & 0xFFFFFFFF);
break 4;
} while (false);
C9284::f9284(($l6 + 256) & 0xFFFFFFFF);
$t127 = $l6 + 184; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$t128 = ((unpack('V', $__astroCompiler_M, $t127)[1]) === 4294967294);
if ($t128) { break 2; }
} while (false);
C9360::f9360(($l6 + 184) & 0xFFFFFFFF);
} while (false);
$t129 = $l4 + 5; $t130 = $l10; if ($t129 < 0 || $t129 + 1 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255);
$t131 = $l4; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l7 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l7 + 28; $t133 = $l13; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l7 + 24; $t135 = $l12; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l7 + 20; $t137 = $l11; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
C10936::f10936(($l6 + 24) & 0xFFFFFFFF, $l2, $l3);
$t138 = $l6 + 232; $t139 = 0; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$t140 = $l6 + 229; $t141 = 2; if ($t140 < 0 || $t140 + 1 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255);
$t142 = $l6 + 192; $t143 = 0; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l6 + 184; $t145 = 4294967296; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
__st64($__astroCompiler_M, $t144, $t145);
$t146 = $l6 + 240; $t147 = 0; if ($t146 < 0 || $t146 + 2 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255);
C10459::f10459(($l6 + 148) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF, $l4, ($l6 + 184) & 0xFFFFFFFF);
$t148 = $l6 + 152; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l6 + 256; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l6 + 160; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l6 + 264; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l6 + 168; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l6 + 272; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
do {
do {
$t157 = $l6 + 148; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$l4 = unpack('V', $__astroCompiler_M, $t157)[1];
$t158 = ($l4 === 4294967294);
if ($t158) { break 1; }
$t159 = $l6 + 176; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$l14 = unpack('P', $__astroCompiler_M, $t159)[1];
$t160 = $l6 + 272; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
$t161 = $l0 + 20; $t162 = unpack('P', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
__st64($__astroCompiler_M, $t161, $t162);
$t163 = $l6 + 264; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
$t164 = $l0 + 12; $t165 = unpack('P', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
$t166 = $l6 + 256; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
$t167 = $l0 + 4; $t168 = unpack('P', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
__st64($__astroCompiler_M, $t167, $t168);
$t169 = $l0 + 28; $t170 = $l14; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
__st64($__astroCompiler_M, $t169, $t170);
break 2;
} while (false);
$t171 = $l6 + 272; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
$t172 = $l0 + 20; $t173 = unpack('P', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
$t174 = $l6 + 264; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
$t175 = $l0 + 12; $t176 = unpack('P', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
__st64($__astroCompiler_M, $t175, $t176);
$t177 = $l6 + 256; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
$t178 = $l0 + 4; $t179 = unpack('P', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
__st64($__astroCompiler_M, $t178, $t179);
} while (false);
$t180 = $l0; $t181 = $l4; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
C7416::f7416(($l6 + 184) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l6 + 288) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
