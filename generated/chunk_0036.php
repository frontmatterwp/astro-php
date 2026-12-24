<?php
namespace AstroPHP\Internal\Generated;
function f1061($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l4 = ($__astroPHP_G0 - 192) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l16 = unpack('P', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l17 = unpack('P', $__astroPHP_M, $t1)[1];
$l5 = ($l17 & 0xFFFFFFFF);
$t2 = f353($l5);
$t3 = $t2;
if ($t3) { break 1; }
$l6 = 0;
$l7 = $l5;
break 2;
} while (false);
f891(($l4 + 160) & 0xFFFFFFFF, $l1);
$t4 = $l4 + 172; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l4 + 16; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l4 + 180; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l4 + 24; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l4 + 168; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l6 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l4 + 160; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l18 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l1 + 296; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l7 = ord($__astroPHP_M[$t12]);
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
$t13 = (($l7 & 255) !== 103);
if ($t13) { break 1; }
$t14 = $l6;
if ($t14) { break 2; }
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
do {
$t15 = $l1 + 552; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ord($__astroPHP_M[$t15]);
if ($t16) { break 1; }
$l8 = 2;
$l9 = 0;
$l10 = $l6;
$t17 = (($l5 & 255) + 4294967249) & 0xFFFFFFFF;
if ($t17 === 0) { break 3; } elseif ($t17 === 1) { break 2; } else { break 23; }
} while (false);
do {
$l5 = $l5 & 255;
$t18 = ($l5 + 4294967249) & 0xFFFFFFFF;
if ($t18 === 0) { break 3; } elseif ($t18 === 1) { break 2; } else { break 1; }
} while (false);
$l9 = 0;
$t19 = ($l5 === 72);
if ($t19) { break 7; }
$l8 = 2;
break 21;
} while (false);
$l5 = $l7 & 255;
$t20 = ($l5 !== 143);
if ($t20) { break 2; }
$l8 = 1;
break 5;
} while (false);
do {
$t21 = f353($l7);
$t22 = $t21;
if ($t22) { break 1; }
$l5 = $l7 & 255;
$t23 = ($l5 === 143);
if ($t23) { break 3; }
$t24 = ($l5 !== 109);
if ($t24) { break 19; }
$l8 = 0;
$t25 = f1069(($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
$l7 = $t25;
break 4;
} while (false);
f891(($l4 + 160) & 0xFFFFFFFF, $l1);
$t26 = (($l7 & 255) === 40);
if ($t26) { break 13; }
f781($l1, 40);
$t27 = $l4 + 172; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l4 + 16; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l4 + 180; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l4 + 24; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$l5 = 0;
$t33 = $l1 + 296; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = ((ord($__astroPHP_M[$t33])) !== 160);
if ($t34) { break 7; }
$l8 = 0;
break 27;
} while (false);
do {
$t35 = ($l5 === 109);
if ($t35) { break 1; }
$t36 = f353($l7);
$t37 = ($t36 === 0);
if ($t37) { break 18; }
$l5 = 0;
$l8 = 2;
$l7 = $l7 & 255;
$t38 = ($l7 !== 40);
if ($t38) { break 6; }
$l10 = $l6;
break 21;
} while (false);
$l8 = 1;
$t39 = f1070(($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
$l7 = $t39;
break 2;
} while (false);
$l8 = 0;
$t40 = f1069(($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
$l7 = $t40;
} while (false);
f306(($l1 + 320) & 0xFFFFFFFF, $l7);
} while (false);
$l5 = 0;
break 7;
} while (false);
do {
$t41 = (($l17 & 65536) === 0);
if ($t41) { break 1; }
$t42 = f795(($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t42);
$t43 = $l1 + 296; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l7 = ord($__astroPHP_M[$t43]);
} while (false);
$l8 = 2;
$l5 = 1;
$l10 = $l7 & 255;
$t44 = ($l10 === 109);
if ($t44) { break 6; }
$t45 = ($l10 === 143);
if ($t45) { break 6; }
$l8 = 2;
$t46 = f353($l7);
$t47 = ($t46 === 0);
if ($t47) { break 14; }
$l5 = $l7 & 255;
f891(($l4 + 32) & 0xFFFFFFFF, $l1);
$t48 = $l1 + 296; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$l7 = ((unpack('P', $__astroPHP_M, $t48)[1]) & 0xFFFFFFFF);
do {
$t49 = ($l5 !== 40);
if ($t49) { break 1; }
$l5 = 0;
$t50 = (($l7 & 255) === 160);
if ($t50) { break 10; }
} while (false);
$t51 = $l4 + 44; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l4 + 16; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l4 + 52; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l4 + 24; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$l5 = 1;
$t57 = $l4 + 40; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l10 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l4 + 32; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$l18 = unpack('P', $__astroPHP_M, $t58)[1];
do {
$l9 = $l7 & 255;
$t59 = ($l9 !== 40);
if ($t59) { break 1; }
$l6 = $l10;
break 10;
} while (false);
do {
$t60 = ($l9 === 103);
if ($t60) { break 1; }
$l9 = 1;
break 16;
} while (false);
$t61 = ($l10 === 0);
if ($t61) { break 5; }
$t62 = $l4 + 168; $t63 = $l10; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l4 + 160; $t65 = $l18; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$l7 = ($l4 + 44) & 0xFFFFFFFF;
$t66 = $l7; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l4 + 172; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l7 + 8; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l4 + 180; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
f1071($l4, $l1, 1, ($l4 + 160) & 0xFFFFFFFF, $l2);
$t72 = $l4 + 4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l7 = unpack('V', $__astroPHP_M, $t72)[1];
break 4;
} while (false);
$l10 = $l6;
$t73 = ($l7 !== 50);
if ($t73) { break 6; }
break 15;
} while (false);
$t74 = $l4 + 168; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l10 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l4 + 160; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$l18 = unpack('P', $__astroPHP_M, $t75)[1];
break 9;
} while (false);
$t76 = $l4 + 168; $t77 = $l6; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l4 + 160; $t79 = $l18; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l4 + 16; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l4 + 172; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$t83 = $l4 + 24; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = $l4 + 180; $t85 = unpack('P', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
f1071(($l4 + 8) & 0xFFFFFFFF, $l1, 0, ($l4 + 160) & 0xFFFFFFFF, $l2);
$t86 = $l4 + 12; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l7 = unpack('V', $__astroPHP_M, $t86)[1];
} while (false);
$l1 = 40;
break 23;
} while (false);
f2988(1065916);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t87 = $l1 + 296; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$t88 = ((ord($__astroPHP_M[$t87])) !== 160);
if ($t88) { break 11; }
break 17;
} while (false);
$t89 = f1072(($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t89);
f891(($l4 + 64) & 0xFFFFFFFF, $l1);
$l7 = ($l4 + 76) & 0xFFFFFFFF;
$t90 = $l7; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$t91 = $l4 + 16; $t92 = unpack('P', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l7 + 8; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = $l4 + 24; $t95 = unpack('P', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$t96 = $l1 + 296; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$l7 = ord($__astroPHP_M[$t96]);
$l8 = 1;
$l9 = 0;
$t97 = $l4 + 72; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l10 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = $l4 + 64; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$l18 = unpack('P', $__astroPHP_M, $t98)[1];
break 8;
} while (false);
$t99 = $l1 + 296; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
$l17 = unpack('P', $__astroPHP_M, $t99)[1];
$l7 = ($l17 & 0xFFFFFFFF);
$l5 = $l7 & 255;
$t100 = ($l5 === 40);
if ($t100) { break 2; }
$t101 = ($l5 !== 160);
if ($t101) { break 5; }
$l7 = ($l17 & 0xFFFFFFFF);
$l5 = 0;
} while (false);
$l8 = 2;
$t102 = (($l7 & 255) === 160);
if ($t102) { break 3; }
$l10 = $l6;
break 10;
} while (false);
$t103 = $l4 + 172; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l4 + 16; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l4 + 180; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l4 + 24; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l4 + 168; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l10 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = $l4 + 160; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$l18 = unpack('P', $__astroPHP_M, $t110)[1];
$l5 = 0;
} while (false);
$l8 = 0;
break 8;
} while (false);
do {
$t111 = ($l6 === 0);
if ($t111) { break 1; }
$t112 = $l4 + 168; $t113 = $l6; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l4 + 16; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
$t115 = $l4 + 172; $t116 = unpack('P', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
__st64($__astroPHP_M, $t115, $t116);
$t117 = $l4 + 24; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
$t118 = $l4 + 180; $t119 = unpack('P', $__astroPHP_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
__st64($__astroPHP_M, $t118, $t119);
$t120 = $l4 + 160; $t121 = $l18; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$t122 = $l1 + 544; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l11 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = f829($l11, ($l18 & 0xFFFFFFFF), ((__shru64($l18, 32)) & 0xFFFFFFFF), ($l4 + 160) & 0xFFFFFFFF);
$l6 = $t123;
do {
do {
$t124 = $l11 + 8; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l7 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = $l7 + 16; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l8 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = ($l8 < 8);
if ($t126) { break 1; }
$l10 = (($l8 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t127 = $l7; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$t128 = ($l10 < (unpack('V', $__astroPHP_M, $t127)[1]));
if ($t128) { break 1; }
$t129 = $l7 + 16; $t130 = $l10; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
break 2;
} while (false);
$t131 = f2853($l11, 4, 8);
$l10 = $t131;
$t132 = ($l10 === 0);
if ($t132) { break 15; }
} while (false);
$t133 = $l10 + 4; $t134 = $l6; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$l12 = 1;
$t135 = $l10; $t136 = 1; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$l8 = 2;
$l13 = 1;
break 13;
} while (false);
f2953(1063889, 40, 1065932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 2;
$l9 = 0;
} while (false);
$l10 = $l6;
} while (false);
$t137 = (($l7 & 255) === 160);
if ($t137) { break 3; }
$l5 = $l9;
} while (false);
$t138 = $l6;
if ($t138) { break 3; }
} while (false);
$t139 = $l4 + 104; $t140 = 0; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
break 3;
} while (false);
$t141 = ($l6 === 0);
if ($t141) { break 3; }
$l5 = $l9;
break 4;
} while (false);
$t142 = $l4 + 104; $t143 = $l10; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l4 + 96; $t145 = $l18; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
__st64($__astroPHP_M, $t144, $t145);
$t146 = $l4 + 16; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
$t147 = $l4 + 108; $t148 = unpack('P', $__astroPHP_M, $t146)[1]; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
__st64($__astroPHP_M, $t147, $t148);
$t149 = $l4 + 24; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
$t150 = $l4 + 116; $t151 = unpack('P', $__astroPHP_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
__st64($__astroPHP_M, $t150, $t151);
} while (false);
f1073(($l4 + 160) & 0xFFFFFFFF, $l1, ($l4 + 96) & 0xFFFFFFFF, $l5);
$t152 = $l4 + 172; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l11 = unpack('V', $__astroPHP_M, $t152)[1];
$t153 = $l4 + 168; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l13 = unpack('V', $__astroPHP_M, $t153)[1];
$t154 = $l4 + 164; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l12 = unpack('V', $__astroPHP_M, $t154)[1];
$t155 = $l4 + 160; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l10 = unpack('V', $__astroPHP_M, $t155)[1];
break 4;
} while (false);
$l10 = 0;
$l5 = $l9;
break 3;
} while (false);
f781($l1, 40);
} while (false);
$l10 = 0;
} while (false);
f380(($l4 + 128) & 0xFFFFFFFF, $l1);
f1051(($l4 + 160) & 0xFFFFFFFF, $l1);
f807($l1);
$t156 = $l1 + 548; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l14 = unpack('V', $__astroPHP_M, $t156)[1];
$t157 = $l1 + 544; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l9 = unpack('V', $__astroPHP_M, $t157)[1];
$t158 = f1074(($l4 + 160) & 0xFFFFFFFF, $l9);
$l15 = $t158;
do {
do {
$t159 = $l9 + 8; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l6 = unpack('V', $__astroPHP_M, $t159)[1];
$t160 = $l6 + 16; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$l7 = unpack('V', $__astroPHP_M, $t160)[1];
$t161 = ($l7 < 68);
if ($t161) { break 1; }
$l7 = (($l7 + 4294967228) & 0xFFFFFFFF) & 4294967292;
$t162 = $l6; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$t163 = ($l7 < (unpack('V', $__astroPHP_M, $t162)[1]));
if ($t163) { break 1; }
$t164 = $l6 + 16; $t165 = $l7; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
break 2;
} while (false);
$t166 = f2853($l9, 4, 68);
$l7 = $t166;
$t167 = ($l7 === 0);
if ($t167) { break 2; }
} while (false);
$t168 = $l7 + 20; $t169 = $l11; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l7 + 16; $t171 = $l13; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l7 + 12; $t173 = $l12; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l7 + 8; $t175 = $l10; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l7 + 4; $t177 = $l14; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l7; $t179 = $l2; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l4 + 128; if ($t180 < 0 || $t180 + 8 > $__astroPHP_N) __oob($t180);
$t181 = $l7 + 24; $t182 = unpack('P', $__astroPHP_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroPHP_N) __oob($t181);
__st64($__astroPHP_M, $t181, $t182);
$t183 = $l4 + 136; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
$t184 = $l7 + 32; $t185 = unpack('P', $__astroPHP_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroPHP_N) __oob($t184);
__st64($__astroPHP_M, $t184, $t185);
$t186 = $l4 + 144; if ($t186 < 0 || $t186 + 8 > $__astroPHP_N) __oob($t186);
$t187 = $l7 + 40; $t188 = unpack('P', $__astroPHP_M, $t186)[1]; if ($t187 < 0 || $t187 + 8 > $__astroPHP_N) __oob($t187);
__st64($__astroPHP_M, $t187, $t188);
$t189 = $l4 + 152; if ($t189 < 0 || $t189 + 8 > $__astroPHP_N) __oob($t189);
$t190 = $l7 + 48; $t191 = unpack('P', $__astroPHP_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroPHP_N) __oob($t190);
__st64($__astroPHP_M, $t190, $t191);
$t192 = $l7 + 65; $t193 = $l5; if ($t192 < 0 || $t192 + 1 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255);
$t194 = $l7 + 64; $t195 = $l8; if ($t194 < 0 || $t194 + 1 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255);
$t196 = $l7 + 60; $t197 = 4294967295; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroPHP_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroPHP_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l7 + 56; $t199 = $l15; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = ($l3 === 0);
if ($t200) { break 2; }
f736(($l1 + 360) & 0xFFFFFFFF, $l7);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 64;
} while (false);
$t201 = $l0 + 4; $t202 = $l7; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l0; $t204 = $l1; if ($t203 < 0 || $t203 + 1 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255);
$__astroPHP_G0 = ($l4 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1062($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070287, 18);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1063($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f283($l0, 50);
f283($l0, 62);
f864(($l2 + 8) & 0xFFFFFFFF, $l0);
f807($l0);
do {
$t0 = $l0 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = (__s32((__s8_32(ord($__astroPHP_M[$t0])))) > __s32(4294967295));
if ($t1) { break 1; }
$t2 = $l0 + 536; $t3 = 1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
} while (false);
$t4 = $l0 + 548; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
do {
do {
$t5 = $l0 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l4 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l0 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l0 < 36);
if ($t8) { break 1; }
$l0 = (($l0 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t9 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l0 < (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l5 + 16; $t12 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l4, 4, 36);
$l0 = $t13;
$t14 = $l0;
if ($t14) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l2 + 16; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 16; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l2 + 24; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l0 + 24; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l0 + 32; $t29 = 4294967295; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1064($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = $l0 + 288; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l0 + 552; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ord($__astroPHP_M[$t2]);
if ($t3) { break 1; }
$t4 = $l3 + 36; $t5 = 0; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255);
$t6 = $l3 + 20; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l6 = $l4;
break 2;
} while (false);
f1082(($l3 + 20) & 0xFFFFFFFF, $l0);
$t8 = $l3 + 36; if ($t8 < 0 || $t8 + 2 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 553; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l6 = ((((ord($__astroPHP_M[$t8]) | (ord($__astroPHP_M[$t8 + 1]) << 8))) & 1) ? 64 : 0) | (ord($__astroPHP_M[$t9]));
} while (false);
$t10 = $l0 + 553; $t11 = $l6; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
f1083(($l3 + 8) & 0xFFFFFFFF, $l0, $l5, ($l3 + 20) & 0xFFFFFFFF, $l2);
$t12 = $l3 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l3 + 44; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l2 = ord($__astroPHP_M[$t15]);
$t16 = $l3 + 40; $t17 = $l2; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$t18 = f2561(($l3 + 40) & 0xFFFFFFFF);
$l6 = $t18;
$t19 = $l0 + 553; $t20 = $l4; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l0 + 548; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l4 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l0 + 544; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l7 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l3 + 60; $t24 = $l7; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 56; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3 + 48; $t28 = 4; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l3 + 92; $t30 = 2; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = f414($l7, $l1, $l4, $l2, $l5, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, $l6 | ((int)((((($l2 + 4294967261) & 0xFFFFFFFF) & 255) < 2))));
$l2 = $t31;
do {
$t32 = $l0 + 553; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = (__s32((__s8_32(ord($__astroPHP_M[$t32])))) > __s32(4294967295));
if ($t33) { break 1; }
f739(($l0 + 360) & 0xFFFFFFFF, $l2);
} while (false);
$__astroPHP_G0 = ($l3 + 96) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1065($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l2 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = f1077($l0);
$l3 = $t0;
$t1 = $l2 + 11; $t2 = $l3; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$t3 = $l0 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l14 = unpack('P', $__astroPHP_M, $t3)[1];
f283($l0, 109);
$t4 = $l0 + 553; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l4 = ord($__astroPHP_M[$t4]);
$t5 = $l0 + 553; $t6 = 0; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
f298(($l2 + 12) & 0xFFFFFFFF, $l0, 132, 100, ($l14 & 0xFFFFFFFF), ((__shru64($l14, 32)) & 0xFFFFFFFF), ($l2 + 11) & 0xFFFFFFFF);
$t7 = $l0 + 553; $t8 = $l4; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l6 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l2 + 20; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l14 = unpack('P', $__astroPHP_M, $t11)[1];
f283($l0, 132);
do {
do {
$t12 = f334($l0, 40);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = $l0 + 296; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = f905(ord($__astroPHP_M[$t14]));
$t16 = ($t15 === 0);
if ($t16) { break 1; }
f380(($l2 + 80) & 0xFFFFFFFF, $l0);
$t17 = $l2 + 108; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l7 = ord($__astroPHP_M[$t17]);
f1051(($l2 + 36) & 0xFFFFFFFF, $l0);
break 2;
} while (false);
$l7 = 2;
$t18 = $l2 + 64; $t19 = 2; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
} while (false);
do {
$t20 = (($l7 & 255) !== 2);
if ($t20) { break 1; }
$l8 = __mul32($l6, 88);
$l9 = ($l0 + 320) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t21 = ($l8 === $l4);
if ($t21) { break 2; }
do {
do {
do {
do {
$l10 = ($l5 + $l4) & 0xFFFFFFFF;
$l11 = ($l10 + 8) & 0xFFFFFFFF;
$t22 = $l11; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ord($__astroPHP_M[$t22]);
if ($t23 === 0) { break 1; } elseif ($t23 === 1) { break 4; } elseif ($t23 === 2) { break 2; } else { break 1; }
} while (false);
do {
do {
$t24 = (($l10 + 20) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (($l10 + 24) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = f1078(unpack('V', $__astroPHP_M, $t24)[1], unpack('V', $__astroPHP_M, $t25)[1]);
$l12 = $t26 & 255;
$t27 = f892($l12);
$t28 = $t27;
if ($t28) { break 1; }
$l12 = ($l12 + 4294967216) & 0xFFFFFFFF;
$t29 = ($l12 > 7);
if ($t29) { break 2; }
$t30 = ($l12 === 2);
if ($t30) { break 2; }
} while (false);
f1079(($l2 + 68) & 0xFFFFFFFF, $l11);
$t31 = $l2 + 76; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l12 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l2 + 72; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l13 = unpack('V', $__astroPHP_M, $t32)[1];
f1079(($l2 + 12) & 0xFFFFFFFF, ($l10 + 44) & 0xFFFFFFFF);
$t33 = $l2 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l2 + 20; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (($l10 + 12) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = (($l10 + 16) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = f1080($l13, $l12, unpack('V', $__astroPHP_M, $t33)[1], unpack('V', $__astroPHP_M, $t34)[1], unpack('V', $__astroPHP_M, $t35)[1], unpack('V', $__astroPHP_M, $t36)[1]);
f306($l9, $t37);
f26(($l2 + 12) & 0xFFFFFFFF);
f26(($l2 + 68) & 0xFFFFFFFF);
} while (false);
$t38 = $l11; $t39 = 1; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = (($l10 + 32) & 0xFFFFFFFF); $t41 = 4294967295; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
break 2;
} while (false);
f1079(($l2 + 68) & 0xFFFFFFFF, $l11);
$t42 = $l2 + 76; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l11 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l2 + 72; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l12 = unpack('V', $__astroPHP_M, $t43)[1];
f1079(($l2 + 12) & 0xFFFFFFFF, ($l10 + 44) & 0xFFFFFFFF);
$t44 = $l2 + 16; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l2 + 20; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (($l10 + 12) & 0xFFFFFFFF); if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = (($l10 + 16) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = f1081($l12, $l11, unpack('V', $__astroPHP_M, $t44)[1], unpack('V', $__astroPHP_M, $t45)[1], unpack('V', $__astroPHP_M, $t46)[1], unpack('V', $__astroPHP_M, $t47)[1]);
f306($l9, $t48);
f26(($l2 + 12) & 0xFFFFFFFF);
f26(($l2 + 68) & 0xFFFFFFFF);
} while (false);
$l4 = ($l4 + 88) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f2953(1063889, 40, 1065948);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f807($l0);
$t49 = $l0 + 548; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l8 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l0 + 544; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l11 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = f1074(($l2 + 36) & 0xFFFFFFFF, $l11);
$l9 = $t51;
do {
do {
do {
$t52 = $l11 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l10 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l10 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l4 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = ($l4 < 76);
if ($t54) { break 1; }
$l4 = (($l4 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t55 = $l10; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = ($l4 < (unpack('V', $__astroPHP_M, $t55)[1]));
if ($t56) { break 1; }
$t57 = $l10 + 16; $t58 = $l4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 2;
} while (false);
$t59 = f2853($l11, 4, 76);
$l4 = $t59;
$t60 = ($l4 === 0);
if ($t60) { break 2; }
} while (false);
$t61 = $l4 + 24; $t62 = $l14; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l4 + 20; $t64 = $l6; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l4 + 16; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l4 + 12; $t68 = 0; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l4 + 8; $t70 = 31; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
$t71 = $l4 + 4; $t72 = $l8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l4; $t74 = $l1; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 80; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l4 + 32; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l2 + 88; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l4 + 40; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l2 + 96; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l4 + 48; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l2 + 104; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l4 + 56; $t86 = unpack('V', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 60; $t88 = $l7; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255);
$l10 = ($l2 + 109) & 0xFFFFFFFF;
$t89 = $l10; if ($t89 < 0 || $t89 + 2 > $__astroPHP_N) __oob($t89);
$t90 = $l4 + 61; $t91 = (ord($__astroPHP_M[$t89]) | (ord($__astroPHP_M[$t89 + 1]) << 8)); if ($t90 < 0 || $t90 + 2 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255);
$t92 = $l10 + 2; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$t93 = $l4 + 63; $t94 = ord($__astroPHP_M[$t92]); if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255);
$t95 = $l4 + 72; $t96 = $l3; if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255);
$t97 = $l4 + 68; $t98 = 4294967295; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l4 + 64; $t100 = $l9; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
do {
$t101 = $l0 + 553; if ($t101 < 0 || $t101 + 1 > $__astroPHP_N) __oob($t101);
$t102 = (__s32((__s8_32(ord($__astroPHP_M[$t101])))) >= __s32(0));
if ($t102) { break 1; }
f739(($l0 + 360) & 0xFFFFFFFF, $l4);
} while (false);
$__astroPHP_G0 = ($l2 + 112) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1066($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = f1077($l0);
$l3 = $t0;
f337($l0);
do {
do {
$t1 = f334($l0, 50);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l2 + 12; $t4 = 255; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
break 2;
} while (false);
f1075(($l2 + 12) & 0xFFFFFFFF, $l0);
} while (false);
f283($l0, 40);
f380(($l2 + 48) & 0xFFFFFFFF, $l0);
f1051(($l2 + 80) & 0xFFFFFFFF, $l0);
f807($l0);
$t5 = $l0 + 548; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 544; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = f1074(($l2 + 80) & 0xFFFFFFFF, $l5);
$l6 = $t7;
do {
do {
do {
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l7 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l8 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l8 < 88);
if ($t10) { break 1; }
$l8 = (($l8 + 4294967208) & 0xFFFFFFFF) & 4294967292;
$t11 = $l7; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l8 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l7 + 16; $t14 = $l8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, 88);
$l8 = $t15;
$t16 = ($l8 === 0);
if ($t16) { break 2; }
} while (false);
$t17 = $l8 + 4; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
__copy($__astroPHP_M, ($l8 + 8) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF, 36);
$t21 = $l8 + 84; $t22 = $l3; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l8 + 80; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l8 + 76; $t26 = $l6; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 72; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l8 + 68; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l2 + 64; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l8 + 60; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l2 + 56; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l8 + 52; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l2 + 48; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l8 + 44; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
do {
$t39 = $l0 + 553; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$t40 = (__s32((__s8_32(ord($__astroPHP_M[$t39])))) > __s32(4294967295));
if ($t40) { break 1; }
f738(($l0 + 360) & 0xFFFFFFFF, $l8);
} while (false);
$__astroPHP_G0 = ($l2 + 112) & 0xFFFFFFFF;
$s0 = $l8;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1067($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1075704, 97);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1068($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l1 + 28; $t1 = 21; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 24; $t3 = ($l0 + 8) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f743(($l1 + 12) & 0xFFFFFFFF, 1060081, ($l1 + 24) & 0xFFFFFFFF);
$t4 = f510(1072859, ($l1 + 12) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = f2628($t4, unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
$t8 = f2633($t7, 1072863, 30);
$l0 = $t8;
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1069($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1078640, 65);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1070($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1076892, 5, 1076897, 51);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1071($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f283($l1, 103);
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l6 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
$t1 = f334($l1, 66);
$t2 = $t1;
if ($t2) { break 1; }
f1236(($l5 + 8) & 0xFFFFFFFF, $l1, $l6);
$t3 = $l5 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l8 = ord($__astroPHP_M[$t4]);
break 2;
} while (false);
f283($l1, 110);
f380(($l5 + 16) & 0xFFFFFFFF, $l1);
f283($l1, 133);
$t5 = $l1 + 548; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
do {
do {
$t6 = $l1 + 544; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l9 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l9 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l10 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l10 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l7 < 44);
if ($t9) { break 1; }
$l7 = (($l7 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t10 = $l10; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ($l7 < (unpack('V', $__astroPHP_M, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l10 + 16; $t13 = $l7; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l9, 4, 44);
$l7 = $t14;
$t15 = ($l7 === 0);
if ($t15) { break 3; }
} while (false);
$t16 = $l7 + 4; $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l7; $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 16; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l7 + 8; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l5 + 24; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l7 + 16; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l5 + 32; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l7 + 24; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l5 + 40; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l7 + 32; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l7 + 40; $t33 = 4294967295; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l8 = 0;
} while (false);
f807($l1);
$t34 = $l1 + 548; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l10 = unpack('V', $__astroPHP_M, $t34)[1];
do {
$t35 = $l1 + 552; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = ord($__astroPHP_M[$t35]);
if ($t36) { break 1; }
$t37 = f1241($l4, $l10);
f306(($l1 + 320) & 0xFFFFFFFF, $t37);
} while (false);
do {
do {
$t38 = $l1 + 544; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l9 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l9 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l6 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l6 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l1 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l1 < 52);
if ($t41) { break 1; }
$l1 = (($l1 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t42 = $l6; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l1 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l6 + 16; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = f2853($l9, 4, 52);
$l1 = $t46;
$t47 = ($l1 === 0);
if ($t47) { break 2; }
} while (false);
$t48 = $l1 + 4; $t49 = $l10; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 48; $t53 = $l2; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$t54 = $l1 + 44; $t55 = 4294967295; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 40; $t57 = $l7; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 36; $t59 = $l8; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = $l3; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l1 + 8; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l3 + 8; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l1 + 16; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l3 + 16; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l1 + 24; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l3 + 24; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l1 + 32; $t71 = unpack('V', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0 + 4; $t73 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l0; $t75 = 40; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$__astroPHP_G0 = ($l5 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1072($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1077529, 5, 1077534, 53);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1073($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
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
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 0);
if ($t2) { break 1; }
do {
do {
$t3 = $l5 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l6 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l7 < 8);
if ($t5) { break 1; }
$l7 = (($l7 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t6 = $l6; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l7 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l6 + 16; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l5, 4, 8);
$l7 = $t10;
$t11 = ($l7 === 0);
if ($t11) { break 5; }
} while (false);
$t12 = $l4 + 44; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 36; $t15 = 4294967296; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l4 + 32; $t17 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 544; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l2 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = f829(unpack('V', $__astroPHP_M, $t18)[1], $l5, $l7, $l2);
f286(($l4 + 32) & 0xFFFFFFFF, 1, $t21);
$t22 = f334($l1, 100);
$t23 = $t22;
if ($t23) { break 2; }
break 8;
} while (false);
$t24 = $l4 + 44; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 40; $t27 = 0; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 32; $t29 = 4; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 296; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l2 = ord($__astroPHP_M[$t30]);
$t31 = ($l2 === 109);
if ($t31) { break 2; }
$t32 = ($l2 !== 143);
if ($t32) { break 8; }
f1085(($l4 + 8) & 0xFFFFFFFF, $l1);
$t33 = $l4 + 12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
f286(($l4 + 32) & 0xFFFFFFFF, 2, unpack('V', $__astroPHP_M, $t33)[1]);
break 8;
} while (false);
do {
do {
$t34 = $l1 + 296; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$l2 = ord($__astroPHP_M[$t34]);
$t35 = ($l2 === 109);
if ($t35) { break 1; }
$t36 = ($l2 === 143);
if ($t36) { break 2; }
f242($l0, $l1);
break 12;
} while (false);
$t37 = ($l3 === 0);
if ($t37) { break 6; }
$t38 = $l1 + 552; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = (ord($__astroPHP_M[$t38])) & 1;
if ($t39) { break 4; }
break 6;
} while (false);
$t40 = ($l3 === 0);
if ($t40) { break 4; }
$t41 = $l1 + 552; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = (((ord($__astroPHP_M[$t41])) & 1) === 0);
if ($t42) { break 4; }
$t43 = f1090($l5, $l7);
f306(($l1 + 320) & 0xFFFFFFFF, $t43);
break 4;
} while (false);
f1057(($l4 + 48) & 0xFFFFFFFF, $l1, $l3);
f718(($l4 + 32) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
break 6;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = f1090($l5, $l7);
f306(($l1 + 320) & 0xFFFFFFFF, $t44);
break 2;
} while (false);
f1085(($l4 + 24) & 0xFFFFFFFF, $l1);
$t45 = $l4 + 28; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
f286(($l4 + 32) & 0xFFFFFFFF, 2, unpack('V', $__astroPHP_M, $t45)[1]);
break 2;
} while (false);
f1057(($l4 + 48) & 0xFFFFFFFF, $l1, $l3);
f718(($l4 + 32) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
} while (false);
$t46 = $l1 + 552; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = ((ord($__astroPHP_M[$t46])) !== 1);
if ($t47) { break 1; }
$t48 = $l3;
if ($t48) { break 1; }
$t49 = $l4 + 36; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ((unpack('V', $__astroPHP_M, $t49)[1]) !== 1);
if ($t50) { break 1; }
f2604(($l4 + 16) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t51 = $l4 + 20; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ((unpack('V', $__astroPHP_M, $t51)[1]) === 0);
if ($t52) { break 2; }
$t53 = $l4 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
f2555(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t53)[1]);
do {
$t54 = $l4 + 56; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ((unpack('V', $__astroPHP_M, $t54)[1]) !== 4);
if ($t55) { break 1; }
$t56 = $l4 + 52; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = (unpack('V', $__astroPHP_M, $t56)[1]); if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ((unpack('V', $__astroPHP_M, $t57)[1]) === 1701869940);
if ($t58) { break 4; }
} while (false);
f541(($l4 + 48) & 0xFFFFFFFF);
} while (false);
f283($l1, 40);
$t59 = $l4 + 40; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l0 + 8; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l4 + 32; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l0; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
break 3;
} while (false);
f2967(0, 0, 1065964);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f541(($l4 + 48) & 0xFFFFFFFF);
$t65 = $l4 + 40; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l0 + 8; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l4 + 32; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l0; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
} while (false);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1074($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
do {
$t0 = $l0 + 28; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 2);
if ($t1) { break 1; }
do {
do {
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l2 < 32);
if ($t4) { break 1; }
$l2 = (($l2 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t5 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l2 < (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l3 + 16; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = f2853($l1, 4, 32);
$l2 = $t9;
$t10 = ($l2 === 0);
if ($t10) { break 3; }
} while (false);
$t11 = $l0 + 24; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l2 + 24; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l0 + 16; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l2 + 16; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 8; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l0; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l2; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
} while (false);
$s0 = $l2;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1075($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 160);
if ($t1) { break 1; }
f380($l2, $l1);
do {
do {
$t2 = $l2 + 28; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ord($__astroPHP_M[$t2]);
if ($t3) { break 1; }
$t4 = f2543($l2);
$t5 = $t4;
if ($t5) { break 2; }
} while (false);
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = f1076(unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t7)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t8);
} while (false);
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 28; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 20; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 12; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l2; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 4; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l0; $t22 = 2; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
break 2;
} while (false);
f864(($l0 + 4) & 0xFFFFFFFF, $l1);
$t23 = $l0; $t24 = 0; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

