<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C236 {
public static function f236($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l5 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l5 + 20; $t2 = $l6; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 24; $t5 = ($l6 + (__mul32($l7, 28))) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 141, 1);
$l8 = $t6;
$l9 = $l8 ^ 1;
$l10 = 0;
$l11 = 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t7 = $l10 & 1;
if ($t7) { break 1; }
$l12 = __mul32($l7, 28);
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l10 = $l12;
$t8 = $l10;
if ($t8) { break 1; }
$l1 = $l7;
$l12 = $l6;
break 3;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l12 = ($l10 + 4294967268) & 0xFFFFFFFF;
$l13 = ($l12 + $l6) & 0xFFFFFFFF;
$t9 = $l13; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 30);
if ($t10) { continue 1; }
break;
}
$l7 = ($l7 - $l1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l12 = ($l13 + 28) & 0xFFFFFFFF;
} while (false);
$l10 = (int)(($l10 === 0));
$t11 = $l4 & 1;
if ($t11) { break 2; }
$l4 = 0;
break 3;
} while (false);
$t12 = $l0; $t13 = 4294967294; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 5;
} while (false);
do {
$t14 = $l1;
if ($t14) { break 1; }
$l4 = 1;
$l1 = 0;
break 2;
} while (false);
do {
$t15 = $l12; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) === 45);
if ($t16) { break 1; }
$l4 = 1;
break 3;
} while (false);
do {
$t17 = C238::f238(($l5 + 20) & 0xFFFFFFFF);
$l13 = $t17;
$t18 = (($l13 & 255) === 255);
if ($t18) { break 1; }
$t19 = $l5 + 31; $t20 = $l13; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
C239::f239(($l5 + 32) & 0xFFFFFFFF, ($l5 + 31) & 0xFFFFFFFF, $l2);
$t21 = $l5 + 32; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l13 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l13 === 4294967294);
if ($t22) { break 1; }
$t23 = $l5 + 60; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 28; $t25 = unpack('V', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l5 + 52; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 20; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l5 + 44; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 12; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l5 + 36; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 4; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l0; $t36 = $l13; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 5;
} while (false);
C240::f240(($l5 + 8) & 0xFFFFFFFF, 1, $l12, $l1, 1080132);
$l4 = 0;
$t37 = $l5 + 12; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l1 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l5 + 8; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l12 = unpack('V', $__astroCompiler_M, $t38)[1];
} while (false);
$t39 = ($l1 === 0);
if ($t39) { continue 2; }
} while (false);
$l14 = 1;
$l15 = 0;
$l16 = 1;
do {
$t40 = (($l11 & 1) === 0);
if ($t40) { break 1; }
$t41 = $l12; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$l13 = ord($__astroCompiler_M[$t41]);
$l16 = (int)(($l13 !== 57));
$l15 = (int)(($l13 === 57));
} while (false);
do {
do {
$t42 = ($l15 >= $l1);
if ($t42) { break 1; }
$t43 = ($l12 === 0);
if ($t43) { break 1; }
$l11 = $l15;
do {
do {
$t44 = (($l12 + (__mul32($l15, 28))) & 0xFFFFFFFF); if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$l13 = ord($__astroCompiler_M[$t44]);
$t45 = ((((($l13 > 29)) ? (($l13 + 4294967266) & 0xFFFFFFFF) : 26) & 255) + 4294967295) & 0xFFFFFFFF;
if ($t45 === 0) { break 1; } elseif ($t45 === 1) { break 1; } elseif ($t45 === 2) { break 2; } elseif ($t45 === 3) { break 1; } else { break 4; }
} while (false);
$l11 = ($l15 + 1) & 0xFFFFFFFF;
$l14 = 0;
break 3;
} while (false);
$l14 = 1;
$l11 = ($l15 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$l11 = $l15;
} while (false);
$t46 = C238::f238(($l5 + 20) & 0xFFFFFFFF);
$l17 = $t46;
do {
do {
$t47 = ($l11 !== (($l1 + 4294967295) & 0xFFFFFFFF));
if ($t47) { break 1; }
$t48 = (($l17 & 254) === 4);
if ($t48) { break 1; }
$t49 = (($l12 + (__mul32($l11, 28))) & 0xFFFFFFFF); if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$t50 = ((ord($__astroCompiler_M[$t49])) !== 35);
if ($t50) { break 1; }
$l13 = ($l16) ? 0 : (($l9) ? 0 : 28);
$l1 = ($l13 - (__mul32($l1, 28))) & 0xFFFFFFFF;
$l12 = ($l12 + $l13) & 0xFFFFFFFF;
$l14 = $l8 & ($l16 ^ 1);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t51 = ($l1 === 0);
if ($t51) { break 1; }
C241::f241(($l5 + 32) & 0xFFFFFFFF, $l12, $l2, $l3);
$t52 = $l5 + 32; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l13 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = ($l13 === 4294967294);
if ($t53) { break 2; }
$t54 = $l5 + 60; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 28; $t56 = unpack('V', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l5 + 52; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 20; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l5 + 44; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 12; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l5 + 36; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 4; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l0; $t67 = $l13; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 7;
} while (false);
$t68 = ($l14 === 0);
if ($t68) { break 4; }
C233::f233(($l5 + 32) & 0xFFFFFFFF, $l2, $l3, 0);
$t69 = $l5 + 32; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l1 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = ($l1 === 4294967294);
if ($t70) { break 4; }
$t71 = $l5 + 60; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 28; $t73 = unpack('V', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l5 + 52; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 20; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l5 + 44; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 12; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l5 + 36; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 4; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l0; $t84 = $l1; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
break 6;
} while (false);
$l1 = ($l1 + 28) & 0xFFFFFFFF;
$l12 = ($l12 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l12;
do {
$t85 = $l16 | $l9;
if ($t85) { break 1; }
do {
do {
do {
do {
do {
do {
$t86 = ($l11 >= $l1);
if ($t86) { break 1; }
$t87 = ($l12 === 0);
if ($t87) { break 1; }
$t88 = (($l12 + (__mul32($l11, 28))) & 0xFFFFFFFF); if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$t89 = (((((ord($__astroCompiler_M[$t88])) + 4294967261) & 0xFFFFFFFF) & 255) < 2);
if ($t89) { break 2; }
} while (false);
C233::f233(($l5 + 32) & 0xFFFFFFFF, $l2, $l3, 1);
$t90 = $l5 + 32; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l13 = unpack('V', $__astroCompiler_M, $t90)[1];
$t91 = ($l13 === 4294967294);
if ($t91) { break 2; }
$t92 = $l5 + 60; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 28; $t94 = unpack('V', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l5 + 52; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 20; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l5 + 44; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l0 + 12; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l5 + 36; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 4; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l0; $t105 = $l13; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
break 9;
} while (false);
$t106 = ($l1 === 1);
if ($t106) { break 3; }
C241::f241(($l5 + 32) & 0xFFFFFFFF, ($l12 + 28) & 0xFFFFFFFF, $l2, $l3);
$t107 = $l5 + 32; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l13 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = ($l13 === 4294967294);
if ($t108) { break 2; }
$t109 = $l5 + 60; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 28; $t111 = unpack('V', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l5 + 52; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 20; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l5 + 44; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l0 + 12; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
$t118 = $l5 + 36; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 4; $t120 = unpack('P', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
__st64($__astroCompiler_M, $t119, $t120);
$t121 = $l0; $t122 = $l13; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
break 8;
} while (false);
$l13 = ($l12 + 28) & 0xFFFFFFFF;
break 4;
} while (false);
$l13 = ($l12 + 56) & 0xFFFFFFFF;
do {
$t123 = ($l11 <= $l15);
if ($t123) { break 1; }
$t124 = ($l1 === 2);
if ($t124) { break 3; }
C241::f241(($l5 + 32) & 0xFFFFFFFF, $l13, $l2, $l3);
do {
$t125 = $l5 + 32; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l13 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = ($l13 === 4294967294);
if ($t126) { break 1; }
$t127 = $l5 + 60; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 28; $t129 = unpack('V', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l5 + 52; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$t131 = $l0 + 20; $t132 = unpack('P', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l5 + 44; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l0 + 12; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l5 + 36; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$t137 = $l0 + 4; $t138 = unpack('P', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
$t139 = $l0; $t140 = $l13; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
break 8;
} while (false);
$l13 = ($l12 + 84) & 0xFFFFFFFF;
} while (false);
C241::f241(($l5 + 32) & 0xFFFFFFFF, $l12, $l2, $l3);
$t141 = $l5 + 32; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$l15 = unpack('V', $__astroCompiler_M, $t141)[1];
$t142 = ($l15 === 4294967294);
if ($t142) { break 3; }
$t143 = $l5 + 60; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$t144 = $l0 + 28; $t145 = unpack('V', $__astroCompiler_M, $t143)[1]; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l5 + 52; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
$t147 = $l0 + 20; $t148 = unpack('P', $__astroCompiler_M, $t146)[1]; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
__st64($__astroCompiler_M, $t147, $t148);
$t149 = $l5 + 44; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
$t150 = $l0 + 12; $t151 = unpack('P', $__astroCompiler_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$t152 = $l5 + 36; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$t153 = $l0 + 4; $t154 = unpack('P', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
$t155 = $l0; $t156 = $l15; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
break 6;
} while (false);
C11809::f11809(1080148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1080164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = ($l12 + (__mul32($l1, 28))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = $l13;
$t157 = ($l1 === $l12);
if ($t157) { break 2; }
$l13 = ($l1 + 28) & 0xFFFFFFFF;
$t158 = $l1; if ($t158 < 0 || $t158 + 1 > $__astroCompiler_N) __oob($t158);
$t159 = $l14 & ((int)(((ord($__astroCompiler_M[$t158])) === 35)));
if ($t159) { continue 1; }
C241::f241(($l5 + 32) & 0xFFFFFFFF, $l1, $l2, $l3);
$t160 = $l5 + 32; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l1 = unpack('V', $__astroCompiler_M, $t160)[1];
$t161 = ($l1 === 4294967294);
if ($t161) { continue 1; }
break;
}
$t162 = $l5 + 60; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 28; $t164 = unpack('V', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l5 + 52; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
$t166 = $l0 + 20; $t167 = unpack('P', $__astroCompiler_M, $t165)[1]; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
__st64($__astroCompiler_M, $t166, $t167);
$t168 = $l5 + 44; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
$t169 = $l0 + 12; $t170 = unpack('P', $__astroCompiler_M, $t168)[1]; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
__st64($__astroCompiler_M, $t169, $t170);
$t171 = $l5 + 36; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
$t172 = $l0 + 4; $t173 = unpack('P', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
$t174 = $l0; $t175 = $l1; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
break 3;
} while (false);
$l11 = 0;
$t176 = (($l17 & 255) === 255);
if ($t176) { continue 1; }
$t177 = $l5 + 31; $t178 = $l17; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255);
C239::f239(($l5 + 32) & 0xFFFFFFFF, ($l5 + 31) & 0xFFFFFFFF, $l2);
$t179 = $l5 + 32; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$l1 = unpack('V', $__astroCompiler_M, $t179)[1];
$t180 = ($l1 === 4294967294);
if ($t180) { continue 1; }
break;
}
$t181 = $l5 + 60; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$t182 = $l0 + 28; $t183 = unpack('V', $__astroCompiler_M, $t181)[1]; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255); $__astroCompiler_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroCompiler_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroCompiler_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l5 + 52; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
$t185 = $l0 + 20; $t186 = unpack('P', $__astroCompiler_M, $t184)[1]; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
__st64($__astroCompiler_M, $t185, $t186);
$t187 = $l5 + 44; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
$t188 = $l0 + 12; $t189 = unpack('P', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
__st64($__astroCompiler_M, $t188, $t189);
$t190 = $l5 + 36; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
$t191 = $l0 + 4; $t192 = unpack('P', $__astroCompiler_M, $t190)[1]; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
__st64($__astroCompiler_M, $t191, $t192);
$t193 = $l0; $t194 = $l1; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255); $__astroCompiler_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroCompiler_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroCompiler_M[$t193 + 3] = chr(($t194 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
