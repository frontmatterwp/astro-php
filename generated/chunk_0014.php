<?php
namespace AstroValidation;
function f532($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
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
$t0 = f758(($l0 + 48) & 0xFFFFFFFF);
$l5 = $t0;
$t1 = ($l5 + 4294967186) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 9; } elseif ($t1 === 2) { break 9; } elseif ($t1 === 3) { break 9; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 9; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 7; } elseif ($t1 === 8) { break 5; } elseif ($t1 === 9) { break 9; } elseif ($t1 === 10) { break 6; } else { break 1; }
} while (false);
do {
do {
do {
do {
do {
$t2 = ($l5 + 4294967286) & 0xFFFFFFFF;
if ($t2 === 0) { break 23; } elseif ($t2 === 1) { break 13; } elseif ($t2 === 2) { break 13; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
do {
$t3 = ($l5 + 4294967198) & 0xFFFFFFFF;
if ($t3 === 0) { break 4; } elseif ($t3 === 1) { break 13; } elseif ($t3 === 2) { break 13; } elseif ($t3 === 3) { break 13; } elseif ($t3 === 4) { break 5; } else { break 1; }
} while (false);
$t4 = ((($l5 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t4) { break 22; }
$t5 = ($l5 === 34);
if ($t5) { break 2; }
$t6 = ($l5 === 39);
if ($t6) { break 2; }
$t7 = ($l5 === 48);
if ($t7) { break 11; }
$t8 = ($l5 === 92);
if ($t8) { break 2; }
$t9 = ($l5 !== 4294967295);
if ($t9) { break 12; }
$t10 = $l0 + 64; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 56; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l0 + 48; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = f515(unpack('V', $__hbM, $t10)[1], ((unpack('V', $__hbM, $t11)[1]) - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t13);
break 22;
} while (false);
$t14 = $l0 + 56; if ($t14 + 4 > $__hbN) __oob($t14);
$l1 = unpack('V', $__hbM, $t14)[1];
$t15 = $l0 + 52; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l1 === (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 21; }
$t17 = $l1; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = ((ord($__hbM[$t17])) !== 10);
if ($t18) { break 21; }
$t19 = $l0 + 56; $t20 = ($l1 + 1) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
break 21;
} while (false);
do {
$t21 = $l1 + 4; if ($t21 + 4 > $__hbN) __oob($t21);
$l0 = unpack('V', $__hbM, $t21)[1];
$t22 = $l1 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = ($l0 !== (unpack('V', $__hbM, $t22)[1]));
if ($t23) { break 1; }
f2856($l1);
$t24 = $l1 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
$l0 = unpack('V', $__hbM, $t24)[1];
} while (false);
$t25 = $l0; $t26 = $l5; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$t27 = $l1 + 4; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l1 + 4; $t29 = ((unpack('V', $__hbM, $t27)[1]) + 1) & 0xFFFFFFFF; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
break 20;
} while (false);
do {
$t30 = $l1 + 4; if ($t30 + 4 > $__hbN) __oob($t30);
$l0 = unpack('V', $__hbM, $t30)[1];
$t31 = $l1 + 8; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = ($l0 !== (unpack('V', $__hbM, $t31)[1]));
if ($t32) { break 1; }
f2856($l1);
$t33 = $l1 + 4; if ($t33 + 4 > $__hbN) __oob($t33);
$l0 = unpack('V', $__hbM, $t33)[1];
} while (false);
$t34 = $l0; $t35 = 8; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$t36 = $l1 + 4; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l1 + 4; $t38 = ((unpack('V', $__hbM, $t36)[1]) + 1) & 0xFFFFFFFF; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
break 19;
} while (false);
do {
$t39 = $l1 + 4; if ($t39 + 4 > $__hbN) __oob($t39);
$l0 = unpack('V', $__hbM, $t39)[1];
$t40 = $l1 + 8; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = ($l0 !== (unpack('V', $__hbM, $t40)[1]));
if ($t41) { break 1; }
f2856($l1);
$t42 = $l1 + 4; if ($t42 + 4 > $__hbN) __oob($t42);
$l0 = unpack('V', $__hbM, $t42)[1];
} while (false);
$t43 = $l0; $t44 = 12; if ($t43 + 1 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255);
$t45 = $l1 + 4; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = $l1 + 4; $t47 = ((unpack('V', $__hbM, $t45)[1]) + 1) & 0xFFFFFFFF; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
break 18;
} while (false);
do {
$t48 = $l1 + 4; if ($t48 + 4 > $__hbN) __oob($t48);
$l0 = unpack('V', $__hbM, $t48)[1];
$t49 = $l1 + 8; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = ($l0 !== (unpack('V', $__hbM, $t49)[1]));
if ($t50) { break 1; }
f2856($l1);
$t51 = $l1 + 4; if ($t51 + 4 > $__hbN) __oob($t51);
$l0 = unpack('V', $__hbM, $t51)[1];
} while (false);
$t52 = $l0; $t53 = 10; if ($t52 + 1 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255);
$t54 = $l1 + 4; if ($t54 + 4 > $__hbN) __oob($t54);
$t55 = $l1 + 4; $t56 = ((unpack('V', $__hbM, $t54)[1]) + 1) & 0xFFFFFFFF; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
break 17;
} while (false);
do {
$t57 = $l1 + 4; if ($t57 + 4 > $__hbN) __oob($t57);
$l0 = unpack('V', $__hbM, $t57)[1];
$t58 = $l1 + 8; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = ($l0 !== (unpack('V', $__hbM, $t58)[1]));
if ($t59) { break 1; }
f2856($l1);
$t60 = $l1 + 4; if ($t60 + 4 > $__hbN) __oob($t60);
$l0 = unpack('V', $__hbM, $t60)[1];
} while (false);
$t61 = $l0; $t62 = 13; if ($t61 + 1 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255);
$t63 = $l1 + 4; if ($t63 + 4 > $__hbN) __oob($t63);
$t64 = $l1 + 4; $t65 = ((unpack('V', $__hbM, $t63)[1]) + 1) & 0xFFFFFFFF; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
break 16;
} while (false);
do {
$t66 = $l1 + 4; if ($t66 + 4 > $__hbN) __oob($t66);
$l0 = unpack('V', $__hbM, $t66)[1];
$t67 = $l1 + 8; if ($t67 + 4 > $__hbN) __oob($t67);
$t68 = ($l0 !== (unpack('V', $__hbM, $t67)[1]));
if ($t68) { break 1; }
f2856($l1);
$t69 = $l1 + 4; if ($t69 + 4 > $__hbN) __oob($t69);
$l0 = unpack('V', $__hbM, $t69)[1];
} while (false);
$t70 = $l0; $t71 = 9; if ($t70 + 1 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255);
$t72 = $l1 + 4; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = $l1 + 4; $t74 = ((unpack('V', $__hbM, $t72)[1]) + 1) & 0xFFFFFFFF; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
break 15;
} while (false);
do {
$t75 = $l1 + 4; if ($t75 + 4 > $__hbN) __oob($t75);
$l0 = unpack('V', $__hbM, $t75)[1];
$t76 = $l1 + 8; if ($t76 + 4 > $__hbN) __oob($t76);
$t77 = ($l0 !== (unpack('V', $__hbM, $t76)[1]));
if ($t77) { break 1; }
f2856($l1);
$t78 = $l1 + 4; if ($t78 + 4 > $__hbN) __oob($t78);
$l0 = unpack('V', $__hbM, $t78)[1];
} while (false);
$t79 = $l0; $t80 = 11; if ($t79 + 1 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255);
$t81 = $l1 + 4; if ($t81 + 4 > $__hbN) __oob($t81);
$t82 = $l1 + 4; $t83 = ((unpack('V', $__hbM, $t81)[1]) + 1) & 0xFFFFFFFF; if ($t82 + 4 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255); $__hbM[$t82 + 1] = chr(($t83 >> 8) & 255); $__hbM[$t82 + 2] = chr(($t83 >> 16) & 255); $__hbM[$t82 + 3] = chr(($t83 >> 24) & 255);
break 14;
} while (false);
f1285(($l4 + 32) & 0xFFFFFFFF, $l0);
$l2 = 1;
do {
$t84 = $l4 + 32; if ($t84 + 4 > $__hbN) __oob($t84);
$t85 = ((unpack('V', $__hbM, $t84)[1]) !== 1);
if ($t85) { break 1; }
$t86 = $l4 + 36; if ($t86 + 4 > $__hbN) __oob($t86);
$l6 = unpack('V', $__hbM, $t86)[1];
f1285(($l4 + 24) & 0xFFFFFFFF, $l0);
$l2 = 1;
$t87 = $l4 + 24; if ($t87 + 4 > $__hbN) __oob($t87);
$t88 = (((unpack('V', $__hbM, $t87)[1]) & 1) === 0);
if ($t88) { break 1; }
$t89 = $l4 + 28; if ($t89 + 4 > $__hbN) __oob($t89);
$l5 = (unpack('V', $__hbM, $t89)[1]) | (($l6 << (4 & 31)) & 0xFFFFFFFF);
$l2 = 0;
} while (false);
do {
$t90 = $l2;
if ($t90) { break 1; }
$t91 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t91) { break 1; }
$t92 = ($l5 === 4294967295);
if ($t92) { break 1; }
do {
$t93 = ($l5 < 128);
if ($t93) { break 1; }
$t94 = $l4 + 44; $t95 = 0; if ($t94 + 4 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255); $__hbM[$t94 + 1] = chr(($t95 >> 8) & 255); $__hbM[$t94 + 2] = chr(($t95 >> 16) & 255); $__hbM[$t94 + 3] = chr(($t95 >> 24) & 255);
f395(($l4 + 16) & 0xFFFFFFFF, $l5, ($l4 + 44) & 0xFFFFFFFF);
$t96 = $l4 + 16; if ($t96 + 4 > $__hbN) __oob($t96);
$l3 = unpack('V', $__hbM, $t96)[1];
do {
$t97 = $l1 + 8; if ($t97 + 4 > $__hbN) __oob($t97);
$t98 = $l1 + 4; if ($t98 + 4 > $__hbN) __oob($t98);
$l5 = unpack('V', $__hbM, $t98)[1];
$t99 = $l4 + 20; if ($t99 + 4 > $__hbN) __oob($t99);
$l0 = unpack('V', $__hbM, $t99)[1];
$t100 = ((((unpack('V', $__hbM, $t97)[1]) - $l5) & 0xFFFFFFFF) >= $l0);
if ($t100) { break 1; }
f2851($l1, $l0);
$t101 = $l1 + 4; if ($t101 + 4 > $__hbN) __oob($t101);
$l5 = unpack('V', $__hbM, $t101)[1];
} while (false);
do {
$t102 = ($l0 === 0);
if ($t102) { break 1; }
__copy($__hbM, $l5, $l3, $l0);
} while (false);
$t103 = $l1 + 4; if ($t103 + 4 > $__hbN) __oob($t103);
$t104 = $l1 + 4; $t105 = ((unpack('V', $__hbM, $t103)[1]) + $l0) & 0xFFFFFFFF; if ($t104 + 4 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255); $__hbM[$t104 + 1] = chr(($t105 >> 8) & 255); $__hbM[$t104 + 2] = chr(($t105 >> 16) & 255); $__hbM[$t104 + 3] = chr(($t105 >> 24) & 255);
break 15;
} while (false);
do {
$t106 = $l1 + 4; if ($t106 + 4 > $__hbN) __oob($t106);
$l0 = unpack('V', $__hbM, $t106)[1];
$t107 = $l1 + 8; if ($t107 + 4 > $__hbN) __oob($t107);
$t108 = ($l0 !== (unpack('V', $__hbM, $t107)[1]));
if ($t108) { break 1; }
f2856($l1);
$t109 = $l1 + 4; if ($t109 + 4 > $__hbN) __oob($t109);
$l0 = unpack('V', $__hbM, $t109)[1];
} while (false);
$t110 = $l0; $t111 = $l5; if ($t110 + 1 > $__hbN) __oob($t110);
$__hbM[$t110] = chr($t111 & 255);
$t112 = $l1 + 4; if ($t112 + 4 > $__hbN) __oob($t112);
$t113 = $l1 + 4; $t114 = ((unpack('V', $__hbM, $t112)[1]) + 1) & 0xFFFFFFFF; if ($t113 + 4 > $__hbN) __oob($t113);
$__hbM[$t113] = chr($t114 & 255); $__hbM[$t113 + 1] = chr(($t114 >> 8) & 255); $__hbM[$t113 + 2] = chr(($t114 >> 16) & 255); $__hbM[$t113 + 3] = chr(($t114 >> 24) & 255);
break 14;
} while (false);
$t115 = $l3; $t116 = 0; if ($t115 + 1 > $__hbN) __oob($t115);
$__hbM[$t115] = chr($t116 & 255);
break 13;
} while (false);
f1297($l0, $l1, $l3);
break 12;
} while (false);
do {
$t117 = $l0 + 56; if ($t117 + 4 > $__hbN) __oob($t117);
$l6 = unpack('V', $__hbM, $t117)[1];
$t118 = $l0 + 52; if ($t118 + 4 > $__hbN) __oob($t118);
$t119 = ($l6 === (unpack('V', $__hbM, $t118)[1]));
if ($t119) { break 1; }
$t120 = $l6; if ($t120 + 1 > $__hbN) __oob($t120);
$t121 = (((((ord($__hbM[$t120])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t121) { break 3; }
} while (false);
do {
$t122 = $l1 + 4; if ($t122 + 4 > $__hbN) __oob($t122);
$l0 = unpack('V', $__hbM, $t122)[1];
$t123 = $l1 + 8; if ($t123 + 4 > $__hbN) __oob($t123);
$t124 = ($l0 !== (unpack('V', $__hbM, $t123)[1]));
if ($t124) { break 1; }
f2856($l1);
$t125 = $l1 + 4; if ($t125 + 4 > $__hbN) __oob($t125);
$l0 = unpack('V', $__hbM, $t125)[1];
} while (false);
$t126 = $l0; $t127 = 0; if ($t126 + 1 > $__hbN) __oob($t126);
$__hbM[$t126] = chr($t127 & 255);
$t128 = $l1 + 4; if ($t128 + 4 > $__hbN) __oob($t128);
$t129 = $l1 + 4; $t130 = ((unpack('V', $__hbM, $t128)[1]) + 1) & 0xFFFFFFFF; if ($t129 + 4 > $__hbN) __oob($t129);
$__hbM[$t129] = chr($t130 & 255); $__hbM[$t129 + 1] = chr(($t130 >> 8) & 255); $__hbM[$t129 + 2] = chr(($t130 >> 16) & 255); $__hbM[$t129 + 3] = chr(($t130 >> 24) & 255);
break 11;
} while (false);
$t131 = (($l5 & 4294967288) === 48);
if ($t131) { break 3; }
$t132 = ($l5 !== 48);
if ($t132) { break 2; }
$t133 = $l2;
if ($t133) { break 8; }
break 9;
} while (false);
$t134 = $l2;
if ($t134) { break 7; }
$l2 = 48;
$l3 = 0;
break 3;
} while (false);
do {
$t135 = ($l2 === 0);
if ($t135) { break 1; }
$t136 = ((($l5 + 4294967247) & 0xFFFFFFFF) < 9);
if ($t136) { break 5; }
} while (false);
$t137 = ($l5 < 128);
if ($t137) { break 7; }
$t138 = $l4 + 44; $t139 = 0; if ($t138 + 4 > $__hbN) __oob($t138);
$__hbM[$t138] = chr($t139 & 255); $__hbM[$t138 + 1] = chr(($t139 >> 8) & 255); $__hbM[$t138 + 2] = chr(($t139 >> 16) & 255); $__hbM[$t138 + 3] = chr(($t139 >> 24) & 255);
f395(($l4 + 8) & 0xFFFFFFFF, $l5, ($l4 + 44) & 0xFFFFFFFF);
$t140 = $l4 + 8; if ($t140 + 4 > $__hbN) __oob($t140);
$l3 = unpack('V', $__hbM, $t140)[1];
do {
$t141 = $l1 + 8; if ($t141 + 4 > $__hbN) __oob($t141);
$t142 = $l1 + 4; if ($t142 + 4 > $__hbN) __oob($t142);
$l5 = unpack('V', $__hbM, $t142)[1];
$t143 = $l4 + 12; if ($t143 + 4 > $__hbN) __oob($t143);
$l0 = unpack('V', $__hbM, $t143)[1];
$t144 = ((((unpack('V', $__hbM, $t141)[1]) - $l5) & 0xFFFFFFFF) >= $l0);
if ($t144) { break 1; }
f2851($l1, $l0);
$t145 = $l1 + 4; if ($t145 + 4 > $__hbN) __oob($t145);
$l5 = unpack('V', $__hbM, $t145)[1];
} while (false);
do {
$t146 = ($l0 === 0);
if ($t146) { break 1; }
__copy($__hbM, $l5, $l3, $l0);
} while (false);
$t147 = $l1 + 4; if ($t147 + 4 > $__hbN) __oob($t147);
$t148 = $l1 + 4; $t149 = ((unpack('V', $__hbM, $t147)[1]) + $l0) & 0xFFFFFFFF; if ($t148 + 4 > $__hbN) __oob($t148);
$__hbM[$t148] = chr($t149 & 255); $__hbM[$t148 + 1] = chr(($t149 >> 8) & 255); $__hbM[$t148 + 2] = chr(($t149 >> 16) & 255); $__hbM[$t148 + 3] = chr(($t149 >> 24) & 255);
break 8;
} while (false);
$t150 = $l2;
if ($t150) { break 2; }
$l3 = ($l5 + 4294967248) & 0xFFFFFFFF;
$l2 = $l5;
$t151 = $l0 + 56; if ($t151 + 4 > $__hbN) __oob($t151);
$l6 = unpack('V', $__hbM, $t151)[1];
$t152 = $l0 + 52; if ($t152 + 4 > $__hbN) __oob($t152);
$t153 = ($l6 === (unpack('V', $__hbM, $t152)[1]));
if ($t153) { break 4; }
} while (false);
$t154 = $l6; if ($t154 + 1 > $__hbN) __oob($t154);
$t155 = (((ord($__hbM[$t154])) & 248) !== 48);
if ($t155) { break 3; }
$t156 = f514($l0);
$l3 = ((((($l3 << (3 & 31)) & 0xFFFFFFFF) + $t156) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$t157 = ($l5 > 51);
if ($t157) { break 3; }
$t158 = $l0 + 56; if ($t158 + 4 > $__hbN) __oob($t158);
$l5 = unpack('V', $__hbM, $t158)[1];
$t159 = $l0 + 52; if ($t159 + 4 > $__hbN) __oob($t159);
$t160 = ($l5 === (unpack('V', $__hbM, $t159)[1]));
if ($t160) { break 3; }
$t161 = $l5; if ($t161 + 1 > $__hbN) __oob($t161);
$t162 = (((ord($__hbM[$t161])) & 248) !== 48);
if ($t162) { break 3; }
$t163 = f514($l0);
$l3 = __s8_32((((((($l3 << (3 & 31)) & 0xFFFFFFFF) + $t163) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF) & 255);
$t164 = (__s32($l3) > __s32(4294967295));
if ($t164) { break 3; }
$l5 = $l3 & 191;
$l3 = ($l2 + 4294967184) & 0xFFFFFFFF;
do {
$t165 = $l1 + 8; if ($t165 + 4 > $__hbN) __oob($t165);
$t166 = $l1 + 4; if ($t166 + 4 > $__hbN) __oob($t166);
$l0 = unpack('V', $__hbM, $t166)[1];
$t167 = ((((unpack('V', $__hbM, $t165)[1]) - $l0) & 0xFFFFFFFF) > 1);
if ($t167) { break 1; }
f2851($l1, 2);
$t168 = $l1 + 4; if ($t168 + 4 > $__hbN) __oob($t168);
$l0 = unpack('V', $__hbM, $t168)[1];
} while (false);
$t169 = $l0 + 1; $t170 = $l5; if ($t169 + 1 > $__hbN) __oob($t169);
$__hbM[$t169] = chr($t170 & 255);
$t171 = $l0; $t172 = $l3; if ($t171 + 1 > $__hbN) __oob($t171);
$__hbM[$t171] = chr($t172 & 255);
$t173 = $l1 + 4; if ($t173 + 4 > $__hbN) __oob($t173);
$t174 = $l1 + 4; $t175 = ((unpack('V', $__hbM, $t173)[1]) + 2) & 0xFFFFFFFF; if ($t174 + 4 > $__hbN) __oob($t174);
$__hbM[$t174] = chr($t175 & 255); $__hbM[$t174 + 1] = chr(($t175 >> 8) & 255); $__hbM[$t174 + 2] = chr(($t175 >> 16) & 255); $__hbM[$t174 + 3] = chr(($t175 >> 24) & 255);
break 6;
} while (false);
$t176 = ($l5 === 48);
if ($t176) { break 3; }
} while (false);
$t177 = $l3; $t178 = 0; if ($t177 + 1 > $__hbN) __oob($t177);
$__hbM[$t177] = chr($t178 & 255);
break 4;
} while (false);
do {
$t179 = $l1 + 4; if ($t179 + 4 > $__hbN) __oob($t179);
$l0 = unpack('V', $__hbM, $t179)[1];
$t180 = $l1 + 8; if ($t180 + 4 > $__hbN) __oob($t180);
$t181 = ($l0 !== (unpack('V', $__hbM, $t180)[1]));
if ($t181) { break 1; }
f2856($l1);
$t182 = $l1 + 4; if ($t182 + 4 > $__hbN) __oob($t182);
$l0 = unpack('V', $__hbM, $t182)[1];
} while (false);
$t183 = $l0; $t184 = $l3; if ($t183 + 1 > $__hbN) __oob($t183);
$__hbM[$t183] = chr($t184 & 255);
$t185 = $l1 + 4; if ($t185 + 4 > $__hbN) __oob($t185);
$t186 = $l1 + 4; $t187 = ((unpack('V', $__hbM, $t185)[1]) + 1) & 0xFFFFFFFF; if ($t186 + 4 > $__hbN) __oob($t186);
$__hbM[$t186] = chr($t187 & 255); $__hbM[$t186 + 1] = chr(($t187 >> 8) & 255); $__hbM[$t186 + 2] = chr(($t187 >> 16) & 255); $__hbM[$t186 + 3] = chr(($t187 >> 24) & 255);
break 3;
} while (false);
$t188 = $l0 + 56; if ($t188 + 4 > $__hbN) __oob($t188);
$l2 = unpack('V', $__hbM, $t188)[1];
$t189 = $l0 + 52; if ($t189 + 4 > $__hbN) __oob($t189);
$t190 = ($l2 === (unpack('V', $__hbM, $t189)[1]));
if ($t190) { break 1; }
$t191 = $l2; if ($t191 + 1 > $__hbN) __oob($t191);
$t192 = (((((ord($__hbM[$t191])) + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t192) { break 1; }
$t193 = f514($l0);
$t194 = $l3; $t195 = 0; if ($t194 + 1 > $__hbN) __oob($t194);
$__hbM[$t194] = chr($t195 & 255);
break 2;
} while (false);
do {
$t196 = $l1 + 4; if ($t196 + 4 > $__hbN) __oob($t196);
$l0 = unpack('V', $__hbM, $t196)[1];
$t197 = $l1 + 8; if ($t197 + 4 > $__hbN) __oob($t197);
$t198 = ($l0 !== (unpack('V', $__hbM, $t197)[1]));
if ($t198) { break 1; }
f2856($l1);
$t199 = $l1 + 4; if ($t199 + 4 > $__hbN) __oob($t199);
$l0 = unpack('V', $__hbM, $t199)[1];
} while (false);
$t200 = $l0; $t201 = $l5; if ($t200 + 1 > $__hbN) __oob($t200);
$__hbM[$t200] = chr($t201 & 255);
$t202 = $l1 + 4; if ($t202 + 4 > $__hbN) __oob($t202);
$t203 = $l1 + 4; $t204 = ((unpack('V', $__hbM, $t202)[1]) + 1) & 0xFFFFFFFF; if ($t203 + 4 > $__hbN) __oob($t203);
$__hbM[$t203] = chr($t204 & 255); $__hbM[$t203 + 1] = chr(($t204 >> 8) & 255); $__hbM[$t203 + 2] = chr(($t204 >> 16) & 255); $__hbM[$t203 + 3] = chr(($t204 >> 24) & 255);
} while (false);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f533($l0, $l1) {
$t0 = f447(1076917, 23);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f534($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0 + 64; if ($t0 + 4 > $__hbN) __oob($t0);
f1267(($l3 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], $l1, $l2);
$t1 = (($l0 + 74) & 0xFFFFFFFF); $t2 = 1; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f535($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
f512(($l2 + 16) & 0xFFFFFFFF, $l3, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 20; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$l5 = ($l1 << (1 & 31)) & 0xFFFFFFFF;
$t3 = $l0 + 216; if ($t3 + 4 > $__hbN) __oob($t3);
f531(($l2 + 24) & 0xFFFFFFFF, (($l5 > 16)) ? $l5 : 16, unpack('V', $__hbM, $t3)[1]);
do {
$t4 = $l2 + 32; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l2 + 28; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$t6 = ((((unpack('V', $__hbM, $t4)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t6) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
} while (false);
do {
$t8 = ($l1 === 0);
if ($t8) { break 1; }
__copy($__hbM, $l5, $l4, $l1);
} while (false);
$t9 = $l2 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l2 + 28; $t11 = ((unpack('V', $__hbM, $t9)[1]) + $l1) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$l6 = ($l0 + 64) & 0xFFFFFFFF;
$l7 = ($l0 + 152) & 0xFFFFFFFF;
do {
do {
while (true) {
$t12 = $l0 + 48; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = $l0 + 56; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
$t14 = f514($l0);
$t15 = $l2 + 43; $t16 = 1; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
f532($l0, ($l2 + 24) & 0xFFFFFFFF, 0, ($l2 + 43) & 0xFFFFFFFF);
do {
$t17 = $l2 + 43; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = ord($__hbM[$t17]);
if ($t18) { break 1; }
$t19 = $l0 + 56; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l0 + 48; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = f533(($l5 - $l1) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t19)[1]) - (unpack('V', $__hbM, $t20)[1])) & 0xFFFFFFFF);
f306($l7, $t21);
} while (false);
$t22 = $l0 + 56; if ($t22 + 4 > $__hbN) __oob($t22);
$l1 = unpack('V', $__hbM, $t22)[1];
$t23 = $l2 + 44; $t24 = $l1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
do {
while (true) {
$t25 = $l0 + 52; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = ($l1 === (unpack('V', $__hbM, $t25)[1]));
if ($t26) { break 2; }
do {
$t27 = $l1; if ($t27 + 1 > $__hbN) __oob($t27);
$l5 = ord($__hbM[$t27]);
$t28 = $l5 + 1086080; if ($t28 + 1 > $__hbN) __oob($t28);
$t29 = ord($__hbM[$t28]);
if ($t29) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t30 = $l0 + 56; $t31 = $l1; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
continue 2;
} while (false);
do {
do {
do {
$t32 = ($l5 === 39);
if ($t32) { break 1; }
$t33 = ($l5 === 92);
if ($t33) { break 2; }
$t34 = ($l5 === 239);
if ($t34) { break 3; }
$t35 = f513($l2, $l0);
break 7;
} while (false);
$t36 = $l2 + 44; if ($t36 + 4 > $__hbN) __oob($t36);
f512($l2, $l3, unpack('V', $__hbM, $t36)[1]);
$t37 = $l2; if ($t37 + 4 > $__hbN) __oob($t37);
$l3 = unpack('V', $__hbM, $t37)[1];
do {
$t38 = $l2 + 32; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = $l2 + 28; if ($t39 + 4 > $__hbN) __oob($t39);
$l5 = unpack('V', $__hbM, $t39)[1];
$t40 = $l2 + 4; if ($t40 + 4 > $__hbN) __oob($t40);
$l1 = unpack('V', $__hbM, $t40)[1];
$t41 = ((((unpack('V', $__hbM, $t38)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t41) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t42 = $l2 + 28; if ($t42 + 4 > $__hbN) __oob($t42);
$l5 = unpack('V', $__hbM, $t42)[1];
} while (false);
do {
$t43 = ($l1 === 0);
if ($t43) { break 1; }
__copy($__hbM, $l5, $l3, $l1);
} while (false);
$t44 = $l0 + 56; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = $l0 + 56; $t46 = ((unpack('V', $__hbM, $t44)[1]) + 1) & 0xFFFFFFFF; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 28; if ($t47 + 4 > $__hbN) __oob($t47);
$l1 = ((unpack('V', $__hbM, $t47)[1]) + $l1) & 0xFFFFFFFF;
$t48 = $l2 + 28; $t49 = $l1; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 24; if ($t50 + 4 > $__hbN) __oob($t50);
$l5 = unpack('V', $__hbM, $t50)[1];
f534($l0, $l5, ($l1 - $l5) & 0xFFFFFFFF);
$l0 = 160;
break 7;
} while (false);
$t51 = $l2 + 44; if ($t51 + 4 > $__hbN) __oob($t51);
f512(($l2 + 8) & 0xFFFFFFFF, $l3, unpack('V', $__hbM, $t51)[1]);
$t52 = $l2 + 8; if ($t52 + 4 > $__hbN) __oob($t52);
$l4 = unpack('V', $__hbM, $t52)[1];
do {
$t53 = $l2 + 32; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l2 + 28; if ($t54 + 4 > $__hbN) __oob($t54);
$l5 = unpack('V', $__hbM, $t54)[1];
$t55 = $l2 + 12; if ($t55 + 4 > $__hbN) __oob($t55);
$l1 = unpack('V', $__hbM, $t55)[1];
$t56 = ((((unpack('V', $__hbM, $t53)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t56) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 28; if ($t57 + 4 > $__hbN) __oob($t57);
$l5 = unpack('V', $__hbM, $t57)[1];
} while (false);
do {
$t58 = ($l1 === 0);
if ($t58) { break 1; }
__copy($__hbM, $l5, $l4, $l1);
} while (false);
$t59 = $l2 + 28; if ($t59 + 4 > $__hbN) __oob($t59);
$t60 = $l2 + 28; $t61 = ((unpack('V', $__hbM, $t59)[1]) + $l1) & 0xFFFFFFFF; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
continue 4;
} while (false);
$t62 = $l2 + 52; $t63 = $l6; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 48; $t65 = $l3; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 60; $t67 = ($l2 + 24) & 0xFFFFFFFF; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 56; $t69 = ($l2 + 44) & 0xFFFFFFFF; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
f511(($l2 + 48) & 0xFFFFFFFF);
$t70 = $l0 + 56; if ($t70 + 4 > $__hbN) __oob($t70);
$l1 = unpack('V', $__hbM, $t70)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
$t71 = $l6; if ($t71 + 4 > $__hbN) __oob($t71);
$t72 = $l3; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = f515(unpack('V', $__hbM, $t71)[1], ($l1 - (unpack('V', $__hbM, $t72)[1])) & 0xFFFFFFFF);
f306($l7, $t73);
} while (false);
$l0 = 1;
} while (false);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
}

function f536($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 1; if ($t2 + 2 > $__hbN) __oob($t2);
$l3 = ((ord($__hbM[$t2]) | (ord($__hbM[$t2 + 1]) << 8))) & 65279;
$t3 = ($l3 === 43136);
if ($t3) { break 1; }
$l0 = ($l2 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = (unpack('V', $__hbM, $t5)[1]); if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$t8 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = unpack('V', $__hbM, $t8)[1];
$t9 = $l4 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
f537(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t6)[1], ($l2 - $l0) & 0xFFFFFFFF, $l0, ((unpack('V', $__hbM, $t9)[1]) - $l0) & 0xFFFFFFFF);
$t10 = $l1; if ($t10 + 4 > $__hbN) __oob($t10);
$l0 = ((unpack('V', $__hbM, $t10)[1]) + 3) & 0xFFFFFFFF;
} while (false);
$t11 = $l1; $t12 = $l0; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
return (int)(($l3 !== 43136));
}

function f537($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 8; $t1 = 1099511627776; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
$t2 = $l5 + 4; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f1402($l0, $l5, $l3, $l4);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f538($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0 + 52; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 56; $t2 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 64; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 48; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = f515(unpack('V', $__hbM, $t3)[1], ($l1 - (unpack('V', $__hbM, $t4)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t5);
return 1;
}

function f539($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$l4 = (($l2 > $l3)) ? $l2 : $l3;
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = ((unpack('V', $__hbM, $t2)[1]) + (__mul32($l2, 12))) & 0xFFFFFFFF;
$t3 = $l1 + 12; if ($t3 + 2 > $__hbN) __oob($t3);
$l5 = (ord($__hbM[$t3]) | (ord($__hbM[$t3 + 1]) << 8));
$t4 = $l1 + 14; if ($t4 + 2 > $__hbN) __oob($t4);
$l6 = (ord($__hbM[$t4]) | (ord($__hbM[$t4 + 1]) << 8));
$l7 = $l6 & 65535;
while (true) {
do {
do {
$t5 = ($l4 === $l2);
if ($t5) { break 1; }
do {
do {
$t6 = ($l7 === 0);
if ($t6) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = $l1 + 8; $t8 = $l2; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = (($l3 + 4) & 0xFFFFFFFF); if ($t9 + 4 > $__hbN) __oob($t9);
$l8 = unpack('V', $__hbM, $t9)[1];
$t10 = $l8;
if ($t10) { break 2; }
break 4;
} while (false);
$t11 = $l0; $t12 = 0; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
$t13 = (($l3 + 8) & 0xFFFFFFFF); if ($t13 + 2 > $__hbN) __oob($t13);
$l9 = (ord($__hbM[$t13]) | (ord($__hbM[$t13 + 1]) << 8));
$t14 = ((($l9 & $l6) & 65535) === 0);
if ($t14) { break 2; }
$t15 = ((($l5 & $l9) & 65535) !== ($l9 & 65535));
if ($t15) { break 2; }
$t16 = $l0 + 8; $t17 = $l9; if ($t16 + 2 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255);
$t18 = $l0 + 4; $t19 = $l8; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l0; $t22 = unpack('V', $__hbM, $t20)[1]; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 14; $t24 = $l6 & ($l9 ^ 4294967295); if ($t23 + 2 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255);
return;
} while (false);
$t25 = $l0; $t26 = 0; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
return;
} while (false);
$l3 = ($l3 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f540($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
f541($l0);
} while (false);
}

function f541($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f26($l0);
} while (false);
}

function f542($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 0);
if ($t1) { break 1; }
f543($l0);
} while (false);
}

function f543($l0) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
f541($l0);
f439(($l0 + 12) & 0xFFFFFFFF);
f540(($l0 + 24) & 0xFFFFFFFF);
f540(($l0 + 36) & 0xFFFFFFFF);
f540(($l0 + 48) & 0xFFFFFFFF);
f540(($l0 + 60) & 0xFFFFFFFF);
f540(($l0 + 72) & 0xFFFFFFFF);
f139($l0, 88, 4);
}

function f544($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 64; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 60; if ($t4 + 4 > $__hbN) __oob($t4);
f174(unpack('V', $__hbM, $t4)[1], 1, $l1);
} while (false);
}

function f545($l0) {
f546($l0);
f547($l0);
}

function f546($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === 0);
if ($t2) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
f543($l0);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f547($l0) {
f1536($l0, 4, 4);
}

function f548($l0) {
f1451($l0);
f2666($l0);
}

function f549($l0) {
f1451($l0);
f547($l0);
}

function f550($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
f174(unpack('V', $__hbM, $t2)[1], 4, ($l1 << (3 & 31)) & 0xFFFFFFFF);
} while (false);
}

function f551($l0) {
f2692(($l0 + 12) & 0xFFFFFFFF);
f552(($l0 + 28) & 0xFFFFFFFF);
f553(($l0 + 44) & 0xFFFFFFFF);
f554($l0);
f555($l0);
}

function f552($l0) {
f487($l0, $l0, 36, 8);
}

function f553($l0) {
f487($l0, $l0, 12, 8);
}

function f554($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = ((unpack('V', $__hbM, $t0)[1]) + 16) & 0xFFFFFFFF;
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l0 === 0);
if ($t2) { break 2; }
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
f376($l1);
$l1 = ($l1 + 96) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f555($l0) {
f1536($l0, 16, 96);
}

function f556($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = f514($l0);
$l1 = 92;
do {
$t1 = $l0 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l2 === $l3);
if ($t3) { break 1; }
do {
do {
$t4 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) === 38);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) !== 61);
if ($t7) { break 3; }
$l1 = 95;
$l3 = 1;
break 2;
} while (false);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t8 = $l0 + 56; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 93;
$t10 = ($l4 === $l3);
if ($t10) { break 2; }
$t11 = $l4; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) !== 61);
if ($t12) { break 2; }
$l1 = 94;
$l3 = 2;
} while (false);
$t13 = $l0 + 56; $t14 = ($l2 + $l3) & 0xFFFFFFFF; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
return $l1;
}

function f557($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = f514($l0);
$l1 = 143;
do {
$t1 = $l0 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l2 === $l3);
if ($t3) { break 1; }
do {
do {
$t4 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) === 42);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) !== 61);
if ($t7) { break 3; }
$l1 = 146;
$l3 = 1;
break 2;
} while (false);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t8 = $l0 + 56; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 144;
$t10 = ($l4 === $l3);
if ($t10) { break 2; }
$t11 = $l4; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) !== 61);
if ($t12) { break 2; }
$l1 = 145;
$l3 = 2;
} while (false);
$t13 = $l0 + 56; $t14 = ($l2 + $l3) & 0xFFFFFFFF; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
return $l1;
}

function f558($l0) {
$t0 = f514($l0);
return 168;
}

function f559($l0) {
$t0 = f514($l0);
return 132;
}

function f560($l0) {
$t0 = f514($l0);
return 109;
}

function f561($l0) {
$t0 = f514($l0);
return 131;
}

function f562($l0) {
$t0 = f514($l0);
return 108;
}

function f563($l0) {
$t0 = f514($l0);
return 99;
}

function f564($l0) {
$t0 = f514($l0);
return 100;
}

function f565($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$t0 = f514($l0);
$l1 = 97;
do {
$t1 = $l0 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ($l2 === (unpack('V', $__hbM, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) !== 61);
if ($t5) { break 1; }
$t6 = $l0 + 56; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$l1 = 98;
} while (false);
return $l1;
}

function f566($l0) {
$t0 = f514($l0);
$t1 = f567($l0);
return $t1;
}

function f567($l0) {
global $__hbM, $__hbN;
$l1 = 0;
f1279($l0);
do {
do {
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l1 === (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) === 46);
if ($t4) { break 3; }
$t5 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) === 110);
if ($t6) { break 2; }
} while (false);
$t7 = f1274($l0);
$l1 = $t7;
$t8 = f1273($l0, ((($l1 & 255) === 255)) ? 4294967189 : $l1);
$s0 = $t8;
return $s0;
} while (false);
$t9 = $l0 + 56; $t10 = ($l1 + 1) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = f1273($l0, 156);
$s0 = $t11;
return $s0;
} while (false);
$t12 = $l0 + 56; $t13 = ($l1 + 1) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = f1277($l0);
return $t14;
}

function f568($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = f514($l0);
$l1 = 103;
do {
$t1 = $l0 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l2 === $l3);
if ($t3) { break 1; }
do {
do {
$t4 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) === 61);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) !== 62);
if ($t7) { break 3; }
$l1 = 148;
$l3 = 1;
break 2;
} while (false);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t8 = $l0 + 56; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 104;
$t10 = ($l4 === $l3);
if ($t10) { break 2; }
$t11 = $l4; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) !== 61);
if ($t12) { break 2; }
$l1 = 105;
$l3 = 2;
} while (false);
$t13 = $l0 + 56; $t14 = ($l2 + $l3) & 0xFFFFFFFF; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
return $l1;
}

function f569($l0) {
global $__hbM, $__hbN;
$t0 = f514($l0);
$t1 = $l0 + 64; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 56; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 48; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f570($t0, unpack('V', $__hbM, $t1)[1], ((unpack('V', $__hbM, $t2)[1]) - (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t4);
return 1;
}

function f570($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 8; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 28; $t3 = 20; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 24; $t5 = ($l3 + 8) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f743(($l3 + 12) & 0xFFFFFFFF, 1062671, ($l3 + 24) & 0xFFFFFFFF);
$t6 = f2632(($l3 + 12) & 0xFFFFFFFF);
$t7 = f2628($t6, $l1, $l2);
$l0 = $t7;
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
}

function f571($l0) {
$t0 = f525($l0);
return $t0 & 255;
}

function f572($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$t0 = f514($l0);
$l1 = 96;
do {
$t1 = $l0 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ($l2 === (unpack('V', $__hbM, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) !== 61);
if ($t5) { break 1; }
$t6 = f514($l0);
$l1 = 115;
$t7 = $l0 + 56; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = unpack('V', $__hbM, $t7)[1];
$t8 = $l0 + 52; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ($l2 === (unpack('V', $__hbM, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l2; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) !== 61);
if ($t11) { break 1; }
$t12 = f514($l0);
$l1 = 116;
} while (false);
return $l1;
}

function f573($l0) {
$t0 = f514($l0);
return 130;
}

function f574($l0) {
$t0 = f514($l0);
$t1 = f575($l0);
return $t1;
}

function f575($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
do {
$t3 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = (ord($__hbM[$t3])) + 1083840; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ord($__hbM[$t4]);
if ($t5) { break 1; }
$t6 = f1242($l0);
$l4 = $t6;
break 3;
} while (false);
$l5 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = $l1 + 12; $t8 = $l5; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 60; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
do {
do {
while (true) {
do {
do {
do {
$t10 = ($l6 >= $l5);
if ($t10) { break 1; }
$l4 = 0;
do {
while (true) {
$l7 = ($l5 + $l4) & 0xFFFFFFFF;
$t11 = ($l7 === $l3);
if ($t11) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t12 = $l7; if ($t12 + 1 > $__hbN) __oob($t12);
$l7 = ord($__hbM[$t12]);
$t13 = $l7 + 1084096; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = ((ord($__hbM[$t13])) === 0);
if ($t14) { continue 1; }
break;
}
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t15 = $l0 + 56; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
break 6;
} while (false);
$l8 = ($l5 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
$t17 = ($l4 === 32);
if ($t17) { break 3; }
$l7 = ($l5 + $l4) & 0xFFFFFFFF;
$l9 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l9;
$t18 = $l7; if ($t18 + 1 > $__hbN) __oob($t18);
$l7 = ord($__hbM[$t18]);
$t19 = $l7 + 1084096; if ($t19 + 1 > $__hbN) __oob($t19);
$t20 = ((ord($__hbM[$t19])) === 0);
if ($t20) { continue 1; }
break;
}
$l4 = ($l9 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t21 = $l0 + 56; $t22 = ($l5 + $l4) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = (__s32((__s8_32($l7 & 255))) > __s32(4294967295));
if ($t23) { break 3; }
f520($l1, $l0, $l2);
break 4;
} while (false);
$l5 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = ($l7 !== 92);
if ($t24) { break 1; }
$t25 = f518(($l1 + 12) & 0xFFFFFFFF, $l0);
} while (false);
$l4 = 166;
break 2;
} while (false);
$t26 = f516($l0);
$l4 = 1;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
}

function f576($l0) {
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return 4;
}

function f577($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = ((unpack('V', $__hbM, $t0)[1]) + 1) & 0xFFFFFFFF;
$t1 = $l2 + 28; $t2 = $l3; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 60; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$l5 = $l3;
do {
do {
do {
while (true) {
do {
do {
do {
$t4 = ($l4 >= $l5);
if ($t4) { break 1; }
$t5 = $l1 + 52; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$l7 = 0;
while (true) {
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$t6 = ($l8 === $l6);
if ($t6) { break 7; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t7 = $l8; if ($t7 + 1 > $__hbN) __oob($t7);
$l8 = ord($__hbM[$t7]);
$t8 = $l8 + 1084096; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 0);
if ($t9) { continue 1; }
break;
}
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = ($l5 + 32) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
$t10 = ($l7 === 32);
if ($t10) { break 3; }
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$l6 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l6;
$t11 = $l8; if ($t11 + 1 > $__hbN) __oob($t11);
$l8 = ord($__hbM[$t11]);
$t12 = $l8 + 1084096; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l7 = ($l5 + $l7) & 0xFFFFFFFF;
$t14 = $l1 + 56; $t15 = $l7; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = (__s32((__s8_32($l8 & 255))) > __s32(4294967295));
if ($t16) { break 3; }
f521(($l2 + 16) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $l1);
$t17 = $l2 + 20; if ($t17 + 4 > $__hbN) __oob($t17);
$l7 = unpack('V', $__hbM, $t17)[1];
$t18 = $l2 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$l3 = unpack('V', $__hbM, $t18)[1];
break 5;
} while (false);
$l5 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t19 = ($l8 !== 92);
if ($t19) { break 1; }
f523(($l2 + 8) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 12; if ($t20 + 4 > $__hbN) __oob($t20);
$l7 = unpack('V', $__hbM, $t20)[1];
$t21 = $l2 + 8; if ($t21 + 4 > $__hbN) __oob($t21);
$l3 = unpack('V', $__hbM, $t21)[1];
break 3;
} while (false);
$l7 = ($l7 - $l3) & 0xFFFFFFFF;
break 2;
} while (false);
$t22 = $l1 + 56; $t23 = $l6; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$l7 = ($l6 - $l3) & 0xFFFFFFFF;
} while (false);
$t24 = $l0 + 4; $t25 = $l7; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l3; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f578($l0) {
global $__hbM, $__hbN;
$t0 = f514($l0);
$t1 = $l0 + 64; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 56; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 48; if ($t3 + 4 > $__hbN) __oob($t3);
f579(($l0 + 176) & 0xFFFFFFFF, unpack('V', $__hbM, $t1)[1], ((unpack('V', $__hbM, $t2)[1]) - (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF);
return 2;
}

function f579($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
f1329(($l0 + 12) & 0xFFFFFFFF);
} while (false);
$t3 = $l0 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = ((unpack('V', $__hbM, $t3)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l4 + 4; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 20; $t9 = ($l3 + 1) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
}

function f580($l0) {
$t0 = f514($l0);
$t1 = f581($l0);
return 2;
}

function f581($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = (($l0 + 73) & 0xFFFFFFFF); $t1 = 1; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
f1249(($l0 + 176) & 0xFFFFFFFF);
$t2 = $l0 + 60; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 56; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
while (true) {
do {
do {
do {
do {
$t4 = ($l1 >= $l2);
if ($t4) { break 1; }
$t5 = $l0 + 52; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$l4 = 0;
while (true) {
$l5 = ($l2 + $l4) & 0xFFFFFFFF;
$t6 = ($l5 === $l3);
if ($t6) { break 4; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t7 = $l5; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = (ord($__hbM[$t7])) + 1084352; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 0);
if ($t9) { continue 1; }
break;
}
$l3 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = ($l2 + 32) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
$t10 = ($l3 === 32);
if ($t10) { break 4; }
$l4 = ($l2 + $l3) & 0xFFFFFFFF;
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l5;
$t11 = $l4; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = (ord($__hbM[$t11])) + 1084352; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l3 = ($l5 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l3 = ($l2 + $l3) & 0xFFFFFFFF;
} while (false);
$t14 = $l0 + 56; $t15 = $l3; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$s0 = 2;
return $s0;
} while (false);
$l2 = $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f582($l0) {
$l1 = 0;
$t0 = f514($l0);
do {
$t1 = f583($l0);
$l1 = $t1;
$t2 = (($l1 & 255) !== 255);
if ($t2) { break 1; }
$t3 = f584($l0);
$l1 = 2;
} while (false);
return $l1;
}

function f583($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 107;
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$l4 = ord($__hbM[$t3]);
$t4 = ($l4 + 4294967236) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 3; } else { break 1; }
} while (false);
$t5 = ($l4 !== 33);
if ($t5) { break 4; }
$t6 = f2825($l2, ($l3 - $l2) & 0xFFFFFFFF, 1068412, 3);
$t7 = ($t6 === 0);
if ($t7) { break 4; }
$t8 = $l0 + 212; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = f2792($l2);
$t10 = $t9;
if ($t10) { break 4; }
$t11 = f2793($l2);
$t12 = $t11;
if ($t12) { break 3; }
f1250($l0, 4);
$s0 = 255;
return $s0;
} while (false);
$t13 = f514($l0);
$l1 = 135;
$t14 = $l0 + 56; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = $l0 + 52; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l2 === (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 3; }
$t17 = $l2; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = ((ord($__hbM[$t17])) !== 61);
if ($t18) { break 3; }
$t19 = $l0 + 56; $t20 = ($l2 + 1) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$s0 = 136;
return $s0;
} while (false);
$t21 = f514($l0);
$l1 = 111;
break 2;
} while (false);
$t22 = $l0 + 73; if ($t22 + 1 > $__hbN) __oob($t22);
$t23 = ((ord($__hbM[$t22])) !== 1);
if ($t23) { break 1; }
$t24 = $l0 + 64; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = ($l0 + 152) & 0xFFFFFFFF;
$l0 = unpack('V', $__hbM, $t24)[1];
$t26 = f1251($l0, ($l0 + 4) & 0xFFFFFFFF);
f306($t25, $t26);
$s0 = 255;
return $s0;
} while (false);
return $l1;
}

function f584($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = ($l0 + 176) & 0xFFFFFFFF;
$l3 = ($l0 + 64) & 0xFFFFFFFF;
$l4 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
while (true) {
$t1 = $l1 + 12; $t2 = $l5; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
do {
$t3 = $l0 + 60; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) >= $l5);
if ($t4) { break 1; }
$t5 = $l0 + 52; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$l7 = 0;
do {
while (true) {
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$t6 = ($l8 === $l6);
if ($t6) { break 2; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t7 = $l8; if ($t7 + 1 > $__hbN) __oob($t7);
$l8 = ord($__hbM[$t7]);
$t8 = $l8 + 1086336; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 0);
if ($t9) { continue 1; }
break;
}
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t10 = $l0 + 56; $t11 = $l6; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 64; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l0 + 48; if ($t13 + 4 > $__hbN) __oob($t13);
$l7 = unpack('V', $__hbM, $t13)[1];
$l5 = ($l6 - $l7) & 0xFFFFFFFF;
f537($l2, unpack('V', $__hbM, $t12)[1], $l5, $l7, $l5);
break 7;
} while (false);
$l9 = ($l5 + 32) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
$t14 = ($l7 === 32);
if ($t14) { break 3; }
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$l6 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l6;
$t15 = $l8; if ($t15 + 1 > $__hbN) __oob($t15);
$l8 = ord($__hbM[$t15]);
$t16 = $l8 + 1086336; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = ((ord($__hbM[$t16])) === 0);
if ($t17) { continue 1; }
break;
}
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
$t18 = $l1 + 12; $t19 = $l5; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = ($l8 !== 226);
if ($t20) { break 3; }
$t21 = $l1 + 28; $t22 = $l2; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 24; $t24 = $l3; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 20; $t26 = $l4; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 16; $t28 = ($l1 + 12) & 0xFFFFFFFF; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = f536(($l1 + 16) & 0xFFFFFFFF);
$l5 = $t29;
$t30 = $l1 + 12; if ($t30 + 4 > $__hbN) __oob($t30);
$l7 = unpack('V', $__hbM, $t30)[1];
$t31 = ($l5 === 0);
if ($t31) { break 4; }
$l5 = ($l7 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
$l5 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l0 + 64; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l0 + 48; if ($t33 + 4 > $__hbN) __oob($t33);
$l7 = unpack('V', $__hbM, $t33)[1];
$t34 = $l0 + 52; if ($t34 + 4 > $__hbN) __oob($t34);
f537($l2, unpack('V', $__hbM, $t32)[1], ($l5 - $l7) & 0xFFFFFFFF, $l7, ((unpack('V', $__hbM, $t34)[1]) - $l7) & 0xFFFFFFFF);
$t35 = $l1 + 12; if ($t35 + 4 > $__hbN) __oob($t35);
$l7 = ((unpack('V', $__hbM, $t35)[1]) + 1) & 0xFFFFFFFF;
} while (false);
$t36 = $l0 + 56; $t37 = $l7; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = (($l0 + 73) & 0xFFFFFFFF); $t39 = 1; if ($t38 + 1 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255);
} while (false);
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return 2;
}

function f585($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = f586($l0, $l2, 1067788, 4);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 5;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1067792, 4);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 39;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1067796, 7);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 49;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1067803, 7);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 46;
break 2;
} while (false);
do {
$t10 = f586($l0, $l2, 1067810, 2);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 53;
break 2;
} while (false);
do {
$t12 = f586($l0, $l2, 1067812, 1);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$l0 = 50;
break 2;
} while (false);
do {
$t14 = f586($l0, $l2, 1067813, 5);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$l0 = 52;
break 2;
} while (false);
$t16 = f586($l0, $l2, 1067818, 6);
$l0 = ($t16) ? 51 : 4;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f586($l0, $l1, $l2, $l3) {
$l4 = 0;
$l4 = 0;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$t1 = f3023($l0, $l2, $l1);
$l4 = (int)(($t1 === 0));
} while (false);
return $l4;
}

function f587($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = f586($l0, $l2, 1067824, 4);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 6;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1067828, 6);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 54;
break 2;
} while (false);
$t6 = f586($l0, $l2, 1067834, 5);
$l0 = ($t6) ? 78 : 4;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f588($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = f586($l0, $l2, 1067839, 4);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 10;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1067843, 4);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 9;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1067847, 7);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 11;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1067854, 4);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 8;
break 2;
} while (false);
do {
$t10 = f586($l0, $l2, 1067858, 3);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 7;
break 2;
} while (false);
$t12 = f586($l0, $l2, 1067861, 10);
$l0 = ($t12) ? 55 : 4;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f589($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = f586($l0, $l2, 1067871, 1);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 15;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1067872, 5);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 14;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1067877, 6);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 56;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1067883, 6);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 13;
break 2;
} while (false);
do {
$t10 = f586($l0, $l2, 1067889, 7);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 12;
break 2;
} while (false);
$t12 = f586($l0, $l2, 1067896, 4);
$l0 = ($t12) ? 48 : 4;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f590($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = f586($l0, $l2, 1067900, 3);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 16;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1067903, 3);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 17;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1067906, 5);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 18;
break 2;
} while (false);
$t8 = f586($l0, $l2, 1067911, 6);
$l0 = ($t8) ? 19 : 4;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

