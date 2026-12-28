<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3968 {
public static function f3968($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 416) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 255;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l11 = unpack('P', $__astroCompiler_M, $t0)[1];
$l4 = 0;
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
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l5 = (((unpack('P', $__astroCompiler_M, $t1)[1]) & 0xFFFFFFFF)) & 255;
$t2 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 5; } else { break 1; }
} while (false);
$t3 = ($l5 === 0);
if ($t3) { break 14; }
$t4 = ($l5 === 167);
if ($t4) { break 2; }
} while (false);
C3604::f3604($l1);
C3968::f3968($l2, $l1);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l3 = ord($__astroCompiler_M[$t6]);
break 13;
} while (false);
$l3 = 0;
$t7 = C3969::f3969($l1);
$l4 = $t7;
break 12;
} while (false);
C3612::f3612(($l2 + 160) & 0xFFFFFFFF, $l1);
C3604::f3604($l1);
$l5 = ($l11 & 0xFFFFFFFF);
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l6 = ((unpack('P', $__astroCompiler_M, $t8)[1]) & 0xFFFFFFFF);
$t9 = (($l6 & 255) === 130);
if ($t9) { break 2; }
do {
$t10 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t10) { break 1; }
$l3 = 255;
$l6 = $l6 & 255;
$t11 = ($l6 === 141);
if ($t11) { break 4; }
do {
$t12 = ($l6 === 96);
if ($t12) { break 1; }
C3511::f3511($l1);
C3642::f3642(($l2 + 160) & 0xFFFFFFFF);
$l3 = 255;
break 13;
} while (false);
$t13 = $l1 + 548; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 304; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l1 + 308; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C974::f974(($l2 + 152) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
do {
$t16 = $l2 + 152; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l3 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l3 === 0);
if ($t17) { break 1; }
$t18 = $l2 + 156; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l7 = unpack('V', $__astroCompiler_M, $t18)[1];
C7066::f7066(($l2 + 144) & 0xFFFFFFFF, $l3, $l7, 1114588, 3);
do {
$t19 = $l2 + 144; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l4 === 0);
if ($t20) { break 1; }
$t21 = $l2 + 148; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l7 = unpack('V', $__astroCompiler_M, $t21)[1];
C3504::f3504(($l2 + 136) & 0xFFFFFFFF, $l4, $l7, 1114608, 3);
$t22 = $l2 + 136; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = (((unpack('V', $__astroCompiler_M, $t22)[1]) & 1) === 0);
if ($t23) { break 2; }
do {
$t24 = $l2 + 140; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l3 === 0);
if ($t25) { break 1; }
do {
$t26 = ($l3 < $l7);
if ($t26) { break 1; }
$t27 = ($l3 === $l7);
if ($t27) { break 2; }
break 17;
} while (false);
$t28 = (($l4 + $l3) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = (__s32((__s8_32(ord($__astroCompiler_M[$t28])))) <= __s32(4294967231));
if ($t29) { break 16; }
} while (false);
$t30 = $l1 + 544; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l6 = ((($l6 + $l3) & 0xFFFFFFFF) + 6) & 0xFFFFFFFF;
$t31 = C3668::f3668(unpack('V', $__astroCompiler_M, $t30)[1], $l5, $l6, $l4, $l3);
$l4 = $t31;
$t32 = $l1 + 48; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l1 + 56; $t34 = ((unpack('V', $__astroCompiler_M, $t32)[1]) + $l6) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C3970::f3970(($l2 + 256) & 0xFFFFFFFF, $l1);
$t35 = $l2 + 264; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l11 = unpack('P', $__astroCompiler_M, $t35)[1];
$t36 = $l2 + 256; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$l12 = unpack('P', $__astroCompiler_M, $t36)[1];
$l3 = 7;
break 12;
} while (false);
C3505::f3505(($l2 + 128) & 0xFFFFFFFF, $l3, $l7);
$t37 = $l2 + 128; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = (unpack('V', $__astroCompiler_M, $t37)[1]) & 1;
if ($t38) { break 10; }
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C3604::f3604($l1);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t39 = $l1 + 296; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$l3 = ord($__astroCompiler_M[$t39]);
$t40 = ((($l3 + 4294967184) & 0xFFFFFFFF) < 2);
if ($t40) { break 1; }
$t41 = ($l3 === 0);
if ($t41) { break 5; }
$t42 = ($l3 !== 130);
if ($t42) { continue 4; }
break 3;
} while (false);
C3604::f3604($l1);
do {
$t43 = $l1 + 296; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$l3 = ord($__astroCompiler_M[$t43]);
$t44 = ($l3 !== 112);
if ($t44) { break 1; }
C3604::f3604($l1);
$t45 = $l1 + 296; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$l3 = ord($__astroCompiler_M[$t45]);
} while (false);
$t46 = (($l3 & 255) !== 130);
if ($t46) { continue 1; }
break;
}
} while (false);
break;
}
C3604::f3604($l1);
} while (false);
C3968::f3968(($l2 + 72) & 0xFFFFFFFF, $l1);
$t47 = $l2 + 76; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l4 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l2 + 72; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$l3 = ord($__astroCompiler_M[$t48]);
break 11;
} while (false);
$t49 = $l1 + 304; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l1 + 288; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$l11 = unpack('P', $__astroCompiler_M, $t50)[1];
$l3 = ($l11 & 0xFFFFFFFF);
$t51 = C7186::f7186(((unpack('V', $__astroCompiler_M, $t49)[1]) + $l3) & 0xFFFFFFFF, ((((__shru64($l11, 32)) & 0xFFFFFFFF)) - $l3) & 0xFFFFFFFF, 1114956, 6);
$t52 = ($t51 === 0);
if ($t52) { break 7; }
$t53 = $l1 + 288; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l1 + 304; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l1 + 308; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
C974::f974(($l2 + 64) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t53)[1]) + 6) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t54)[1], unpack('V', $__astroCompiler_M, $t55)[1]);
$t56 = $l2 + 64; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l3 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = ($l3 === 0);
if ($t57) { break 7; }
$t58 = $l2 + 68; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l4 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l2 + 256; $t60 = $l3; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2 + 260; $t62 = ($l3 + $l4) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = C3971::f3971(($l2 + 256) & 0xFFFFFFFF);
$l4 = $t63;
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$t64 = ($l3 <= 14);
if ($t64) { break 4; }
break 5;
} while (false);
C3604::f3604($l1);
$l4 = ($l11 & 0xFFFFFFFF);
do {
$t65 = C3601::f3601($l1, 102);
$t66 = $t65;
if ($t66) { break 1; }
$l3 = 3;
$t67 = C3972::f3972($l1, $l4, 1);
$l4 = $t67;
break 11;
} while (false);
$l3 = 4;
$t68 = C3973::f3973($l1, $l4);
$l4 = $t68;
break 10;
} while (false);
$l3 = 2;
$t69 = C3974::f3974($l1, $l5, 1);
$l4 = $t69;
break 8;
} while (false);
__copy($__astroCompiler_M, ($l2 + 256) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 80);
C3614::f3614($l1, ($l2 + 256) & 0xFFFFFFFF);
break 8;
} while (false);
$t70 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 19457;
if ($t70) { break 2; }
} while (false);
$l3 = ($l4 + 4294967264) & 0xFFFFFFFF;
$t71 = ($l3 > 30);
if ($t71) { break 2; }
$t72 = ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 1073774593) === 0);
if ($t72) { break 2; }
} while (false);
C3604::f3604($l1);
C3975::f3975(($l2 + 240) & 0xFFFFFFFF, $l1);
C5931::f5931(($l2 + 56) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF);
$t73 = $l2 + 56; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = $l2 + 60; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = C3976::f3976(unpack('V', $__astroCompiler_M, $t73)[1], unpack('V', $__astroCompiler_M, $t74)[1]);
$l4 = $t75;
do {
do {
do {
do {
$t76 = $l1 + 296; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$l3 = ord($__astroCompiler_M[$t76]);
$t77 = ($l3 === 130);
if ($t77) { break 1; }
$t78 = ($l3 !== 141);
if ($t78) { break 2; }
C3604::f3604($l1);
do {
$t79 = $l1 + 296; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$t80 = ((ord($__astroCompiler_M[$t79])) !== 130);
if ($t80) { break 1; }
C3604::f3604($l1);
} while (false);
$t81 = $l1 + 548; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l3 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l4;
if ($t82) { break 3; }
C7109::f7109(($l2 + 48) & 0xFFFFFFFF, $l3);
$t83 = $l2 + 340; $t84 = 4294967295; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l2 + 332; $t86 = 0; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l2 + 324; $t88 = 4; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l2 + 316; $t90 = 0; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2 + 308; $t92 = 4; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l2 + 296; $t94 = 0; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l2 + 280; $t96 = 0; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 272; $t98 = 4; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l2 + 264; $t100 = 1; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l1 + 540; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l2 + 348; $t103 = unpack('V', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 544; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l4 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = $l2 + 336; $t106 = $l4; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l2 + 320; $t108 = $l4; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l2 + 284; $t110 = $l4; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l2 + 48; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l2 + 256; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = C3977::f3977($l4, $l5, $l3, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t114;
$t115 = $l2 + 388; $t116 = -4294967290; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l2 + 384; $t118 = 1114956; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l2 + 380; $t120 = ($l5 + 7) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l2 + 376; $t122 = ($l5 + 1) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = C3680::f3680($l1, ($l2 + 376) & 0xFFFFFFFF);
$l6 = $t123;
$t124 = $l1 + 544; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l7 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = $l2 + 248; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
$t126 = $l2 + 360; $t127 = unpack('P', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$t128 = $l2 + 240; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l2 + 352; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
$t131 = C3673::f3673($l7, $l5, $l3, 0, $l6, 0, ($l2 + 352) & 0xFFFFFFFF);
$l6 = $t131;
$t132 = $l1 + 544; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l1 = unpack('V', $__astroCompiler_M, $t132)[1];
C1155::f1155(($l2 + 352) & 0xFFFFFFFF, $l1, 5, $l4);
$t133 = C3667::f3667($l1, $l5, $l3, $l6, ($l2 + 352) & 0xFFFFFFFF, 0);
$l4 = $t133;
break 4;
} while (false);
C3604::f3604($l1);
} while (false);
$t134 = $l1 + 548; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l6 = unpack('V', $__astroCompiler_M, $t134)[1];
$t135 = $l1 + 304; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$t136 = $l1 + 308; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
C974::f974(($l2 + 40) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t135)[1], unpack('V', $__astroCompiler_M, $t136)[1]);
do {
do {
$t137 = $l2 + 40; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$l3 = unpack('V', $__astroCompiler_M, $t137)[1];
$t138 = ($l3 === 0);
if ($t138) { break 1; }
$t139 = $l2 + 44; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
C3504::f3504(($l2 + 32) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t139)[1], 1114962, 8);
$t140 = $l2 + 32; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$t141 = (unpack('V', $__astroCompiler_M, $t140)[1]) & 1;
if ($t141) { break 2; }
} while (false);
$t142 = C3978::f3978($l1, $l5, 1);
$l4 = $t142;
break 3;
} while (false);
$t143 = $l1 + 48; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$t144 = $l2 + 36; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l3 = ((unpack('V', $__astroCompiler_M, $t144)[1]) + $l6) & 0xFFFFFFFF;
$t145 = $l1 + 56; $t146 = ((unpack('V', $__astroCompiler_M, $t143)[1]) + $l3) & 0xFFFFFFFF; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
C3970::f3970(($l2 + 256) & 0xFFFFFFFF, $l1);
$t147 = $l2 + 256; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$l11 = unpack('P', $__astroCompiler_M, $t147)[1];
$t148 = $l2 + 264; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l1 + 296; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l1 + 288; $t152 = $l11; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
__st64($__astroCompiler_M, $t151, $t152);
$t153 = $l1 + 304; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$t154 = $l1 + 308; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
C3784::f3784(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t153)[1], unpack('V', $__astroCompiler_M, $t154)[1], $l3, 1114972);
$t155 = $l2 + 24; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$t156 = $l2 + 28; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
C3505::f3505(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t155)[1], unpack('V', $__astroCompiler_M, $t156)[1]);
$t157 = $l1 + 48; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$t158 = $l2 + 20; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$t159 = $l2 + 16; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$l7 = ((unpack('V', $__astroCompiler_M, $t159)[1]) & 1) ? (((($l3 + (unpack('V', $__astroCompiler_M, $t158)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF) : $l3;
$t160 = $l1 + 56; $t161 = ((unpack('V', $__astroCompiler_M, $t157)[1]) + $l7) & 0xFFFFFFFF; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255); $__astroCompiler_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroCompiler_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroCompiler_M[$t160 + 3] = chr(($t161 >> 24) & 255);
C3970::f3970(($l2 + 256) & 0xFFFFFFFF, $l1);
$t162 = $l2 + 256; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$l11 = unpack('P', $__astroCompiler_M, $t162)[1];
$t163 = $l2 + 264; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
$t164 = $l1 + 296; $t165 = unpack('P', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
$t166 = $l1 + 288; $t167 = $l11; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
__st64($__astroCompiler_M, $t166, $t167);
do {
$t168 = $l4;
if ($t168) { break 1; }
$t169 = $l2 + 340; $t170 = 4294967295; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
__st64($__astroCompiler_M, $t169, $t170);
$t171 = $l2 + 332; $t172 = 0; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l2 + 324; $t174 = 4; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l2 + 316; $t176 = 0; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l2 + 308; $t178 = 4; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
$t179 = $l2 + 296; $t180 = 0; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l2 + 280; $t182 = 0; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l2 + 272; $t184 = 4; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
__st64($__astroCompiler_M, $t183, $t184);
$t185 = $l2 + 264; $t186 = 1; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
__st64($__astroCompiler_M, $t185, $t186);
$t187 = $l2 + 260; $t188 = $l3; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255); $__astroCompiler_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroCompiler_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroCompiler_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l2 + 256; $t190 = $l6; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255); $__astroCompiler_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroCompiler_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroCompiler_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$t191 = $l1 + 540; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$t192 = $l2 + 348; $t193 = unpack('V', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l1 + 544; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$l4 = unpack('V', $__astroCompiler_M, $t194)[1];
$t195 = $l2 + 336; $t196 = $l4; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l2 + 320; $t198 = $l4; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255); $__astroCompiler_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroCompiler_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroCompiler_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = $l2 + 284; $t200 = $l4; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255); $__astroCompiler_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroCompiler_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroCompiler_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = C3977::f3977($l4, $l5, $l7, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t201;
$t202 = $l2 + 364; $t203 = -4294967290; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
__st64($__astroCompiler_M, $t202, $t203);
$t204 = $l2 + 360; $t205 = 1114956; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l2 + 356; $t207 = ($l5 + 7) & 0xFFFFFFFF; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l2 + 352; $t209 = ($l5 + 1) & 0xFFFFFFFF; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = C3680::f3680($l1, ($l2 + 352) & 0xFFFFFFFF);
$l8 = $t210;
$t211 = $l1 + 544; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$l9 = unpack('V', $__astroCompiler_M, $t211)[1];
$t212 = $l2 + 248; if ($t212 < 0 || $t212 + 8 > $__astroCompiler_N) __oob($t212);
$t213 = $l2 + 384; $t214 = unpack('P', $__astroCompiler_M, $t212)[1]; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__st64($__astroCompiler_M, $t213, $t214);
$t215 = $l2 + 240; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
$t216 = $l2 + 376; $t217 = unpack('P', $__astroCompiler_M, $t215)[1]; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
__st64($__astroCompiler_M, $t216, $t217);
$t218 = C3673::f3673($l9, $l5, $l6, 0, $l8, 0, ($l2 + 376) & 0xFFFFFFFF);
$l6 = $t218;
$t219 = $l2 + 388; $t220 = -4294967290; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
__st64($__astroCompiler_M, $t219, $t220);
$t221 = $l2 + 384; $t222 = 1114956; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l2 + 380; $t224 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255); $__astroCompiler_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroCompiler_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroCompiler_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l2 + 376; $t226 = ($l3 + 2) & 0xFFFFFFFF; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$__astroCompiler_M[$t225] = chr($t226 & 255); $__astroCompiler_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroCompiler_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroCompiler_M[$t225 + 3] = chr(($t226 >> 24) & 255);
$t227 = C3680::f3680($l1, ($l2 + 376) & 0xFFFFFFFF);
$l8 = $t227;
$t228 = $l1 + 544; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$t229 = C2779::f2779(unpack('V', $__astroCompiler_M, $t228)[1], $l3, $l7, 0, $l8);
$l3 = $t229;
$t230 = $l1 + 544; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$l1 = unpack('V', $__astroCompiler_M, $t230)[1];
C1155::f1155(($l2 + 400) & 0xFFFFFFFF, $l1, 5, $l4);
$t231 = C3667::f3667($l1, $l5, $l7, $l6, ($l2 + 400) & 0xFFFFFFFF, $l3);
$l4 = $t231;
break 3;
} while (false);
$t232 = $l2 + 388; $t233 = -4294967290; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
__st64($__astroCompiler_M, $t232, $t233);
$t234 = $l2 + 384; $t235 = 1114956; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$__astroCompiler_M[$t234] = chr($t235 & 255); $__astroCompiler_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroCompiler_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroCompiler_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l2 + 380; $t237 = ($l5 + 7) & 0xFFFFFFFF; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$__astroCompiler_M[$t236] = chr($t237 & 255); $__astroCompiler_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroCompiler_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroCompiler_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l2 + 376; $t239 = ($l5 + 1) & 0xFFFFFFFF; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$__astroCompiler_M[$t238] = chr($t239 & 255); $__astroCompiler_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroCompiler_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroCompiler_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = C3680::f3680($l1, ($l2 + 376) & 0xFFFFFFFF);
$l4 = $t240;
$t241 = $l1 + 544; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$l8 = unpack('V', $__astroCompiler_M, $t241)[1];
$t242 = $l2 + 248; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
$t243 = $l2 + 264; $t244 = unpack('P', $__astroCompiler_M, $t242)[1]; if ($t243 < 0 || $t243 + 8 > $__astroCompiler_N) __oob($t243);
__st64($__astroCompiler_M, $t243, $t244);
$t245 = $l2 + 240; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
$t246 = $l2 + 256; $t247 = unpack('P', $__astroCompiler_M, $t245)[1]; if ($t246 < 0 || $t246 + 8 > $__astroCompiler_N) __oob($t246);
__st64($__astroCompiler_M, $t246, $t247);
$t248 = C3673::f3673($l8, $l5, $l6, 0, $l4, 0, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t248;
$t249 = $l2 + 268; $t250 = -4294967290; if ($t249 < 0 || $t249 + 8 > $__astroCompiler_N) __oob($t249);
__st64($__astroCompiler_M, $t249, $t250);
$t251 = $l2 + 264; $t252 = 1114956; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$__astroCompiler_M[$t251] = chr($t252 & 255); $__astroCompiler_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroCompiler_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroCompiler_M[$t251 + 3] = chr(($t252 >> 24) & 255);
$t253 = $l2 + 260; $t254 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$__astroCompiler_M[$t253] = chr($t254 & 255); $__astroCompiler_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroCompiler_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroCompiler_M[$t253 + 3] = chr(($t254 >> 24) & 255);
$t255 = $l2 + 256; $t256 = ($l3 + 2) & 0xFFFFFFFF; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$__astroCompiler_M[$t255] = chr($t256 & 255); $__astroCompiler_M[$t255 + 1] = chr(($t256 >> 8) & 255); $__astroCompiler_M[$t255 + 2] = chr(($t256 >> 16) & 255); $__astroCompiler_M[$t255 + 3] = chr(($t256 >> 24) & 255);
$t257 = C3680::f3680($l1, ($l2 + 256) & 0xFFFFFFFF);
$l8 = $t257;
$t258 = $l1 + 544; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$t259 = C2779::f2779(unpack('V', $__astroCompiler_M, $t258)[1], $l3, $l7, 0, $l8);
$l8 = $t259;
$t260 = $l1 + 304; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$t261 = $l1 + 308; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
C3087::f3087(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t260)[1], unpack('V', $__astroCompiler_M, $t261)[1], $l6, $l3, 1114988);
$t262 = $l1 + 544; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$t263 = $l2 + 8; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$l9 = unpack('V', $__astroCompiler_M, $t263)[1];
$t264 = $l2 + 12; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
$l10 = unpack('V', $__astroCompiler_M, $t264)[1];
$t265 = C3666::f3666(unpack('V', $__astroCompiler_M, $t262)[1], $l6, $l3, $l9, $l10, $l9, $l10);
$l3 = $t265;
$t266 = $l1 + 544; if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
$l1 = unpack('V', $__astroCompiler_M, $t266)[1];
C1155::f1155(($l2 + 352) & 0xFFFFFFFF, $l1, 0, $l3);
$t267 = C3667::f3667($l1, $l5, $l7, $l4, ($l2 + 352) & 0xFFFFFFFF, $l8);
$l4 = $t267;
break 2;
} while (false);
$t268 = $l2 + 268; $t269 = -4294967290; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
__st64($__astroCompiler_M, $t268, $t269);
$t270 = $l2 + 264; $t271 = 1114956; if ($t270 < 0 || $t270 + 4 > $__astroCompiler_N) __oob($t270);
$__astroCompiler_M[$t270] = chr($t271 & 255); $__astroCompiler_M[$t270 + 1] = chr(($t271 >> 8) & 255); $__astroCompiler_M[$t270 + 2] = chr(($t271 >> 16) & 255); $__astroCompiler_M[$t270 + 3] = chr(($t271 >> 24) & 255);
$t272 = $l2 + 260; $t273 = ($l5 + 7) & 0xFFFFFFFF; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
$__astroCompiler_M[$t272] = chr($t273 & 255); $__astroCompiler_M[$t272 + 1] = chr(($t273 >> 8) & 255); $__astroCompiler_M[$t272 + 2] = chr(($t273 >> 16) & 255); $__astroCompiler_M[$t272 + 3] = chr(($t273 >> 24) & 255);
$t274 = $l2 + 256; $t275 = ($l5 + 1) & 0xFFFFFFFF; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroCompiler_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroCompiler_M[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = C3680::f3680($l1, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t276;
$t277 = $l1 + 544; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$l6 = unpack('V', $__astroCompiler_M, $t277)[1];
$t278 = $l2 + 248; if ($t278 < 0 || $t278 + 8 > $__astroCompiler_N) __oob($t278);
$t279 = $l2 + 384; $t280 = unpack('P', $__astroCompiler_M, $t278)[1]; if ($t279 < 0 || $t279 + 8 > $__astroCompiler_N) __oob($t279);
__st64($__astroCompiler_M, $t279, $t280);
$t281 = $l2 + 240; if ($t281 < 0 || $t281 + 8 > $__astroCompiler_N) __oob($t281);
$t282 = $l2 + 376; $t283 = unpack('P', $__astroCompiler_M, $t281)[1]; if ($t282 < 0 || $t282 + 8 > $__astroCompiler_N) __oob($t282);
__st64($__astroCompiler_M, $t282, $t283);
$t284 = C3673::f3673($l6, $l5, $l3, 0, $l4, 0, ($l2 + 376) & 0xFFFFFFFF);
$l4 = $t284;
$t285 = $l1 + 544; if ($t285 < 0 || $t285 + 4 > $__astroCompiler_N) __oob($t285);
$l1 = unpack('V', $__astroCompiler_M, $t285)[1];
$t286 = $l2 + 388; $t287 = $l1; if ($t286 < 0 || $t286 + 4 > $__astroCompiler_N) __oob($t286);
$__astroCompiler_M[$t286] = chr($t287 & 255); $__astroCompiler_M[$t286 + 1] = chr(($t287 >> 8) & 255); $__astroCompiler_M[$t286 + 2] = chr(($t287 >> 16) & 255); $__astroCompiler_M[$t286 + 3] = chr(($t287 >> 24) & 255);
$t288 = $l2 + 384; $t289 = 0; if ($t288 < 0 || $t288 + 4 > $__astroCompiler_N) __oob($t288);
$__astroCompiler_M[$t288] = chr($t289 & 255); $__astroCompiler_M[$t288 + 1] = chr(($t289 >> 8) & 255); $__astroCompiler_M[$t288 + 2] = chr(($t289 >> 16) & 255); $__astroCompiler_M[$t288 + 3] = chr(($t289 >> 24) & 255);
$t290 = $l2 + 376; $t291 = 4; if ($t290 < 0 || $t290 + 8 > $__astroCompiler_N) __oob($t290);
__st64($__astroCompiler_M, $t290, $t291);
$t292 = C3667::f3667($l1, $l5, $l3, $l4, ($l2 + 376) & 0xFFFFFFFF, 0);
$l4 = $t292;
} while (false);
$l3 = 1;
break 4;
} while (false);
$l3 = 1;
$t293 = C3978::f3978($l1, $l5, 1);
$l4 = $t293;
break 3;
} while (false);
$t294 = $l2 + 132; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$l9 = unpack('V', $__astroCompiler_M, $t294)[1];
C3087::f3087(($l2 + 120) & 0xFFFFFFFF, $l3, $l7, 1, $l9, 1115020);
$t295 = $l2 + 120; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$l4 = unpack('V', $__astroCompiler_M, $t295)[1];
$t296 = $l2 + 124; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$l7 = unpack('V', $__astroCompiler_M, $t296)[1];
C7066::f7066(($l2 + 112) & 0xFFFFFFFF, $l4, $l7, 1115036, 7);
do {
do {
$t297 = $l2 + 112; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
$l3 = unpack('V', $__astroCompiler_M, $t297)[1];
$t298 = ($l3 === 0);
if ($t298) { break 1; }
$t299 = $l2 + 116; if ($t299 < 0 || $t299 + 4 > $__astroCompiler_N) __oob($t299);
$l8 = unpack('V', $__astroCompiler_M, $t299)[1];
break 2;
} while (false);
C7066::f7066(($l2 + 104) & 0xFFFFFFFF, $l4, $l7, 1114376, 7);
$t300 = $l2 + 108; if ($t300 < 0 || $t300 + 4 > $__astroCompiler_N) __oob($t300);
$l8 = unpack('V', $__astroCompiler_M, $t300)[1];
$t301 = $l2 + 104; if ($t301 < 0 || $t301 + 4 > $__astroCompiler_N) __oob($t301);
$l3 = unpack('V', $__astroCompiler_M, $t301)[1];
} while (false);
do {
$t302 = $l3;
if ($t302) { break 1; }
C7066::f7066(($l2 + 96) & 0xFFFFFFFF, $l4, $l7, 1114383, 7);
$t303 = $l2 + 100; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$l8 = unpack('V', $__astroCompiler_M, $t303)[1];
$t304 = $l2 + 96; if ($t304 < 0 || $t304 + 4 > $__astroCompiler_N) __oob($t304);
$l3 = unpack('V', $__astroCompiler_M, $t304)[1];
} while (false);
C7170::f7170(($l2 + 88) & 0xFFFFFFFF, $l4, $l7);
do {
do {
$t305 = $l3;
if ($t305) { break 1; }
$t306 = $l2 + 92; if ($t306 < 0 || $t306 + 4 > $__astroCompiler_N) __oob($t306);
$l7 = unpack('V', $__astroCompiler_M, $t306)[1];
$t307 = $l2 + 88; if ($t307 < 0 || $t307 + 4 > $__astroCompiler_N) __oob($t307);
$l8 = unpack('V', $__astroCompiler_M, $t307)[1];
break 2;
} while (false);
C7170::f7170(($l2 + 80) & 0xFFFFFFFF, $l3, $l8);
$t308 = $l2 + 84; if ($t308 < 0 || $t308 + 4 > $__astroCompiler_N) __oob($t308);
$l7 = unpack('V', $__astroCompiler_M, $t308)[1];
$t309 = $l2 + 80; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
$l8 = unpack('V', $__astroCompiler_M, $t309)[1];
} while (false);
do {
do {
do {
$t310 = $l1 + 544; if ($t310 < 0 || $t310 + 4 > $__astroCompiler_N) __oob($t310);
$l10 = unpack('V', $__astroCompiler_M, $t310)[1];
$t311 = $l10 + 8; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
$l3 = unpack('V', $__astroCompiler_M, $t311)[1];
$t312 = $l3 + 16; if ($t312 < 0 || $t312 + 4 > $__astroCompiler_N) __oob($t312);
$l4 = unpack('V', $__astroCompiler_M, $t312)[1];
$t313 = ($l4 < 16);
if ($t313) { break 1; }
$l4 = (($l4 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t314 = $l3; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$t315 = ($l4 < (unpack('V', $__astroCompiler_M, $t314)[1]));
if ($t315) { break 1; }
$t316 = $l3 + 16; $t317 = $l4; if ($t316 < 0 || $t316 + 4 > $__astroCompiler_N) __oob($t316);
$__astroCompiler_M[$t316] = chr($t317 & 255); $__astroCompiler_M[$t316 + 1] = chr(($t317 >> 8) & 255); $__astroCompiler_M[$t316 + 2] = chr(($t317 >> 16) & 255); $__astroCompiler_M[$t316 + 3] = chr(($t317 >> 24) & 255);
break 2;
} while (false);
$t318 = C7214::f7214($l10, 4, 16);
$l4 = $t318;
$t319 = ($l4 === 0);
if ($t319) { break 2; }
} while (false);
$t320 = $l4 + 12; $t321 = $l7; if ($t320 < 0 || $t320 + 4 > $__astroCompiler_N) __oob($t320);
$__astroCompiler_M[$t320] = chr($t321 & 255); $__astroCompiler_M[$t320 + 1] = chr(($t321 >> 8) & 255); $__astroCompiler_M[$t320 + 2] = chr(($t321 >> 16) & 255); $__astroCompiler_M[$t320 + 3] = chr(($t321 >> 24) & 255);
$t322 = $l4 + 8; $t323 = $l8; if ($t322 < 0 || $t322 + 4 > $__astroCompiler_N) __oob($t322);
$__astroCompiler_M[$t322] = chr($t323 & 255); $__astroCompiler_M[$t322 + 1] = chr(($t323 >> 8) & 255); $__astroCompiler_M[$t322 + 2] = chr(($t323 >> 16) & 255); $__astroCompiler_M[$t322 + 3] = chr(($t323 >> 24) & 255);
$l3 = ((($l6 + $l9) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t324 = $l4 + 4; $t325 = $l3; if ($t324 < 0 || $t324 + 4 > $__astroCompiler_N) __oob($t324);
$__astroCompiler_M[$t324] = chr($t325 & 255); $__astroCompiler_M[$t324 + 1] = chr(($t325 >> 8) & 255); $__astroCompiler_M[$t324 + 2] = chr(($t325 >> 16) & 255); $__astroCompiler_M[$t324 + 3] = chr(($t325 >> 24) & 255);
$t326 = $l4; $t327 = $l5; if ($t326 < 0 || $t326 + 4 > $__astroCompiler_N) __oob($t326);
$__astroCompiler_M[$t326] = chr($t327 & 255); $__astroCompiler_M[$t326 + 1] = chr(($t327 >> 8) & 255); $__astroCompiler_M[$t326 + 2] = chr(($t327 >> 16) & 255); $__astroCompiler_M[$t326 + 3] = chr(($t327 >> 24) & 255);
$t328 = $l1 + 48; if ($t328 < 0 || $t328 + 4 > $__astroCompiler_N) __oob($t328);
$t329 = $l1 + 56; $t330 = ((unpack('V', $__astroCompiler_M, $t328)[1]) + $l3) & 0xFFFFFFFF; if ($t329 < 0 || $t329 + 4 > $__astroCompiler_N) __oob($t329);
$__astroCompiler_M[$t329] = chr($t330 & 255); $__astroCompiler_M[$t329 + 1] = chr(($t330 >> 8) & 255); $__astroCompiler_M[$t329 + 2] = chr(($t330 >> 16) & 255); $__astroCompiler_M[$t329 + 3] = chr(($t330 >> 24) & 255);
C3970::f3970(($l2 + 256) & 0xFFFFFFFF, $l1);
$t331 = $l2 + 264; if ($t331 < 0 || $t331 + 8 > $__astroCompiler_N) __oob($t331);
$l11 = unpack('P', $__astroCompiler_M, $t331)[1];
$t332 = $l2 + 256; if ($t332 < 0 || $t332 + 8 > $__astroCompiler_N) __oob($t332);
$l12 = unpack('P', $__astroCompiler_M, $t332)[1];
$l3 = 6;
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t333 = $l1 + 288; $t334 = $l12; if ($t333 < 0 || $t333 + 8 > $__astroCompiler_N) __oob($t333);
__st64($__astroCompiler_M, $t333, $t334);
$t335 = $l1 + 296; $t336 = $l11; if ($t335 < 0 || $t335 + 8 > $__astroCompiler_N) __oob($t335);
__st64($__astroCompiler_M, $t335, $t336);
} while (false);
C3642::f3642(($l2 + 160) & 0xFFFFFFFF);
} while (false);
$t337 = $l0 + 4; $t338 = $l4; if ($t337 < 0 || $t337 + 4 > $__astroCompiler_N) __oob($t337);
$__astroCompiler_M[$t337] = chr($t338 & 255); $__astroCompiler_M[$t337 + 1] = chr(($t338 >> 8) & 255); $__astroCompiler_M[$t337 + 2] = chr(($t338 >> 16) & 255); $__astroCompiler_M[$t337 + 3] = chr(($t338 >> 24) & 255);
$t339 = $l0; $t340 = $l3; if ($t339 < 0 || $t339 + 1 > $__astroCompiler_N) __oob($t339);
$__astroCompiler_M[$t339] = chr($t340 & 255);
$__astroCompiler_G0 = ($l2 + 416) & 0xFFFFFFFF;
return;
} while (false);
C11805::f11805($l4, $l7, 0, $l3, 1115004);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
