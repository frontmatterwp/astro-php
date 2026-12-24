<?php
namespace AstroValidation;
function f1401($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__hbG0 - 160) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 112; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 104; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l3 + 116; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = ($l1 + 152) & 0xFFFFFFFF;
do {
do {
while (true) {
$t7 = $l1 + 288; if ($t7 + 8 > $__hbN) __oob($t7);
$l8 = unpack('P', $__hbM, $t7)[1];
do {
do {
do {
do {
do {
$t8 = $l1 + 296; if ($t8 + 8 > $__hbN) __oob($t8);
$l5 = (((unpack('P', $__hbM, $t8)[1]) & 0xFFFFFFFF)) & 255;
$t9 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t9 === 0) { break 4; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 5; } else { break 1; }
} while (false);
$t10 = ($l5 === 167);
if ($t10) { break 2; }
$t11 = ($l5 === 0);
if ($t11) { break 7; }
$t12 = ($l5 === 132);
if ($t12) { break 7; }
} while (false);
f747(($l3 + 144) & 0xFFFFFFFF, $l1);
$t13 = $l3 + 144; if ($t13 + 8 > $__hbN) __oob($t13);
$l8 = unpack('P', $__hbM, $t13)[1];
$t14 = $l3 + 152; if ($t14 + 8 > $__hbN) __oob($t14);
$l9 = unpack('P', $__hbM, $t14)[1];
$t15 = $l1 + 296; $t16 = $l9; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l1 + 288; $t18 = $l8; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = (($l9 & 0xFFFFFFFF)) & 255;
if ($t19) { continue 4; }
break 6;
} while (false);
$t20 = f745($l1);
f286(($l3 + 104) & 0xFFFFFFFF, 0, $t20);
continue 3;
} while (false);
f337($l1);
$l5 = ($l8 & 0xFFFFFFFF);
do {
$t21 = $l1 + 296; if ($t21 + 8 > $__hbN) __oob($t21);
$l6 = ((unpack('P', $__hbM, $t21)[1]) & 0xFFFFFFFF);
$l7 = $l6 & 255;
$t22 = ($l7 === 130);
if ($t22) { break 1; }
do {
$t23 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t23) { break 1; }
$t24 = ($l7 !== 96);
if ($t24) { break 5; }
f1394(($l3 + 88) & 0xFFFFFFFF, $l1, $l5);
do {
$t25 = $l3 + 88; if ($t25 + 1 > $__hbN) __oob($t25);
$l5 = ord($__hbM[$t25]);
$t26 = ($l5 === 255);
if ($t26) { break 1; }
$t27 = $l3 + 92; if ($t27 + 4 > $__hbN) __oob($t27);
f286(($l3 + 104) & 0xFFFFFFFF, $l5, unpack('V', $__hbM, $t27)[1]);
continue 5;
} while (false);
f747(($l3 + 144) & 0xFFFFFFFF, $l1);
$t28 = $l3 + 144; if ($t28 + 8 > $__hbN) __oob($t28);
$l8 = unpack('P', $__hbM, $t28)[1];
$t29 = $l3 + 152; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l1 + 296; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l1 + 288; $t33 = $l8; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
continue 4;
} while (false);
$t34 = $l1 + 304; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l1 + 288; if ($t35 + 8 > $__hbN) __oob($t35);
$l8 = unpack('P', $__hbM, $t35)[1];
$l6 = ($l8 & 0xFFFFFFFF);
$t36 = $l3 + 144; $t37 = ((unpack('V', $__hbM, $t34)[1]) + $l6) & 0xFFFFFFFF; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 148; $t39 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) - $l6) & 0xFFFFFFFF; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
do {
$t40 = f693(($l3 + 144) & 0xFFFFFFFF, 1071508);
$t41 = $t40;
if ($t41) { break 1; }
$t42 = f755($l1, $l5, 1);
$l5 = $t42;
break 2;
} while (false);
f1393(($l3 + 80) & 0xFFFFFFFF, $l1, $l5, 1);
$t43 = $l3 + 84; if ($t43 + 4 > $__hbN) __oob($t43);
$l5 = unpack('V', $__hbM, $t43)[1];
} while (false);
f286(($l3 + 104) & 0xFFFFFFFF, 1, $l5);
$t44 = $l1 + 296; if ($t44 + 1 > $__hbN) __oob($t44);
$t45 = ord($__hbM[$t44]);
if ($t45) { continue 3; }
$t46 = f724($l4);
$t47 = $l3 + 144; $t48 = $t46; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
f542(($l3 + 144) & 0xFFFFFFFF);
f761(($l3 + 144) & 0xFFFFFFFF, $l1);
$t49 = $l3 + 144; if ($t49 + 8 > $__hbN) __oob($t49);
$l8 = unpack('P', $__hbM, $t49)[1];
$t50 = $l3 + 152; if ($t50 + 8 > $__hbN) __oob($t50);
$t51 = $l1 + 296; $t52 = unpack('P', $__hbM, $t50)[1]; if ($t51 + 8 > $__hbN) __oob($t51);
__st64($__hbM, $t51, $t52);
$t53 = $l1 + 288; $t54 = $l8; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
continue 3;
} while (false);
$t55 = f751($l1, $l5, 1);
f286(($l3 + 104) & 0xFFFFFFFF, 2, $t55);
$t56 = $l1 + 296; if ($t56 + 1 > $__hbN) __oob($t56);
$t57 = ord($__hbM[$t56]);
if ($t57) { continue 2; }
$t58 = f724($l4);
$t59 = $l3 + 144; $t60 = $t58; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
f542(($l3 + 144) & 0xFFFFFFFF);
f761(($l3 + 144) & 0xFFFFFFFF, $l1);
$t61 = $l3 + 144; if ($t61 + 8 > $__hbN) __oob($t61);
$l8 = unpack('P', $__hbM, $t61)[1];
$t62 = $l3 + 152; if ($t62 + 8 > $__hbN) __oob($t62);
$t63 = $l1 + 296; $t64 = unpack('P', $__hbM, $t62)[1]; if ($t63 + 8 > $__hbN) __oob($t63);
__st64($__hbM, $t63, $t64);
$t65 = $l1 + 288; $t66 = $l8; if ($t65 + 8 > $__hbN) __oob($t65);
__st64($__hbM, $t65, $t66);
continue 2;
} while (false);
f337($l1);
$l5 = ($l8 & 0xFFFFFFFF);
do {
do {
$t67 = f334($l1, 102);
$t68 = $t67;
if ($t68) { break 1; }
f830(($l3 + 96) & 0xFFFFFFFF, $l1);
$t69 = $l3 + 96; if ($t69 + 1 > $__hbN) __oob($t69);
$t70 = $l3 + 100; if ($t70 + 4 > $__hbN) __oob($t70);
f1367(($l3 + 144) & 0xFFFFFFFF, ord($__hbM[$t69]), unpack('V', $__hbM, $t70)[1]);
f780($l1, 132);
$t71 = $l1 + 544; if ($t71 + 4 > $__hbN) __oob($t71);
$t72 = $l1 + 548; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = f821(unpack('V', $__hbM, $t71)[1], $l5, unpack('V', $__hbM, $t72)[1], ($l3 + 144) & 0xFFFFFFFF);
f286(($l3 + 104) & 0xFFFFFFFF, 3, $t73);
break 2;
} while (false);
$t74 = f750($l1, $l5);
f286(($l3 + 104) & 0xFFFFFFFF, 4, $t74);
} while (false);
f747(($l3 + 144) & 0xFFFFFFFF, $l1);
$t75 = $l3 + 144; if ($t75 + 8 > $__hbN) __oob($t75);
$l8 = unpack('P', $__hbM, $t75)[1];
$t76 = $l3 + 152; if ($t76 + 8 > $__hbN) __oob($t76);
$t77 = $l1 + 296; $t78 = unpack('P', $__hbM, $t76)[1]; if ($t77 + 8 > $__hbN) __oob($t77);
__st64($__hbM, $t77, $t78);
$t79 = $l1 + 288; $t80 = $l8; if ($t79 + 8 > $__hbN) __oob($t79);
__st64($__hbM, $t79, $t80);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f243($l1);
} while (false);
f780($l1, 132);
f2604(($l3 + 72) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
do {
$t81 = $l3 + 76; if ($t81 + 4 > $__hbN) __oob($t81);
$l5 = unpack('V', $__hbM, $t81)[1];
$t82 = ($l5 === 0);
if ($t82) { break 1; }
$t83 = $l3 + 72; if ($t83 + 4 > $__hbN) __oob($t83);
$l6 = ((unpack('V', $__hbM, $t83)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l6 + 4294967288) & 0xFFFFFFFF;
$t84 = ($l5 === 0);
if ($t84) { break 1; }
$t85 = $l5; if ($t85 + 1 > $__hbN) __oob($t85);
$t86 = ord($__hbM[$t85]);
if ($t86) { break 1; }
$t87 = (($l6 + 4294967292) & 0xFFFFFFFF); if ($t87 + 4 > $__hbN) __oob($t87);
$l5 = unpack('V', $__hbM, $t87)[1];
$t88 = $l5 + 8; if ($t88 + 4 > $__hbN) __oob($t88);
$l6 = unpack('V', $__hbM, $t88)[1];
$t89 = $l3 + 144; $t90 = $l6; if ($t89 + 4 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255); $__hbM[$t89 + 2] = chr(($t90 >> 16) & 255); $__hbM[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l5 + 12; if ($t91 + 4 > $__hbN) __oob($t91);
$t92 = $l3 + 148; $t93 = ($l6 + (unpack('V', $__hbM, $t91)[1])) & 0xFFFFFFFF; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
do {
while (true) {
$t94 = f748(($l3 + 144) & 0xFFFFFFFF);
$l6 = $t94;
$l5 = ($l6 + 4294967287) & 0xFFFFFFFF;
$t95 = ($l5 > 23);
if ($t95) { break 2; }
$t96 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t96) { continue 1; }
break;
}
} while (false);
$t97 = ($l6 !== 4294967295);
if ($t97) { break 1; }
f723(($l3 + 64) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t98 = $l3 + 108; if ($t98 + 4 > $__hbN) __oob($t98);
$t99 = ((unpack('V', $__hbM, $t98)[1]) !== 1);
if ($t99) { break 1; }
f723(($l3 + 56) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$t100 = $l3 + 56; if ($t100 + 1 > $__hbN) __oob($t100);
$l5 = ord($__hbM[$t100]);
$t101 = ($l5 === 255);
if ($t101) { break 2; }
$t102 = $l3 + 60; if ($t102 + 4 > $__hbN) __oob($t102);
$l7 = unpack('V', $__hbM, $t102)[1];
$l6 = 32;
do {
do {
do {
$t103 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ($t103 === 0) { break 2; } elseif ($t103 === 1) { break 1; } else { break 3; }
} while (false);
$l6 = 33;
} while (false);
$t104 = $l0; $t105 = $l6; if ($t104 + 1 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255);
$t106 = $l0 + 4; $t107 = $l7; if ($t106 + 4 > $__hbN) __oob($t106);
$__hbM[$t106] = chr($t107 & 255); $__hbM[$t106 + 1] = chr(($t107 >> 8) & 255); $__hbM[$t106 + 2] = chr(($t107 >> 16) & 255); $__hbM[$t106 + 3] = chr(($t107 >> 24) & 255);
break 4;
} while (false);
f286(($l3 + 104) & 0xFFFFFFFF, $l5, $l7);
} while (false);
f2604(($l3 + 48) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$t108 = $l3 + 52; if ($t108 + 4 > $__hbN) __oob($t108);
$l6 = unpack('V', $__hbM, $t108)[1];
$t109 = $l3 + 48; if ($t109 + 4 > $__hbN) __oob($t109);
$l5 = unpack('V', $__hbM, $t109)[1];
f2604(($l3 + 40) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
do {
do {
do {
$t110 = ($l6 === 0);
if ($t110) { break 1; }
$t111 = ($l5 === 0);
if ($t111) { break 1; }
$t112 = $l3 + 44; if ($t112 + 4 > $__hbN) __oob($t112);
$l6 = unpack('V', $__hbM, $t112)[1];
$t113 = ($l6 === 0);
if ($t113) { break 1; }
$t114 = $l3 + 40; if ($t114 + 4 > $__hbN) __oob($t114);
$l7 = ((((unpack('V', $__hbM, $t114)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$t115 = $l7;
if ($t115) { break 2; }
} while (false);
f2786(($l3 + 16) & 0xFFFFFFFF, ($l2 + 1) & 0xFFFFFFFF);
$t116 = $l3 + 20; if ($t116 + 4 > $__hbN) __oob($t116);
$l5 = unpack('V', $__hbM, $t116)[1];
$t117 = $l3 + 16; if ($t117 + 4 > $__hbN) __oob($t117);
$l6 = unpack('V', $__hbM, $t117)[1];
break 2;
} while (false);
f2577(($l3 + 32) & 0xFFFFFFFF, $l5);
$t118 = $l3 + 32; if ($t118 + 4 > $__hbN) __oob($t118);
$l6 = unpack('V', $__hbM, $t118)[1];
f2577(($l3 + 24) & 0xFFFFFFFF, $l7);
$t119 = $l3 + 28; if ($t119 + 4 > $__hbN) __oob($t119);
$l5 = unpack('V', $__hbM, $t119)[1];
} while (false);
f2786(($l3 + 8) & 0xFFFFFFFF, $l6);
$t120 = $l3 + 128; $t121 = 4294967295; if ($t120 + 4 > $__hbN) __oob($t120);
$__hbM[$t120] = chr($t121 & 255); $__hbM[$t120 + 1] = chr(($t121 >> 8) & 255); $__hbM[$t120 + 2] = chr(($t121 >> 16) & 255); $__hbM[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l3 + 8; if ($t122 + 8 > $__hbN) __oob($t122);
$t123 = $l3 + 120; $t124 = unpack('P', $__hbM, $t122)[1]; if ($t123 + 8 > $__hbN) __oob($t123);
__st64($__hbM, $t123, $t124);
f2786($l3, $l5);
$t125 = $l3 + 140; $t126 = 4294967295; if ($t125 + 4 > $__hbN) __oob($t125);
$__hbM[$t125] = chr($t126 & 255); $__hbM[$t125 + 1] = chr(($t126 >> 8) & 255); $__hbM[$t125 + 2] = chr(($t126 >> 16) & 255); $__hbM[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l3; if ($t127 + 8 > $__hbN) __oob($t127);
$t128 = $l3 + 132; $t129 = unpack('P', $__hbM, $t127)[1]; if ($t128 + 8 > $__hbN) __oob($t128);
__st64($__hbM, $t128, $t129);
$t130 = $l1 + 544; if ($t130 + 4 > $__hbN) __oob($t130);
$l1 = unpack('V', $__hbM, $t130)[1];
$t131 = $l3 + 112; if ($t131 + 8 > $__hbN) __oob($t131);
$t132 = $l3 + 152; $t133 = unpack('P', $__hbM, $t131)[1]; if ($t132 + 8 > $__hbN) __oob($t132);
__st64($__hbM, $t132, $t133);
$t134 = $l3 + 104; if ($t134 + 8 > $__hbN) __oob($t134);
$t135 = $l3 + 144; $t136 = unpack('P', $__hbM, $t134)[1]; if ($t135 + 8 > $__hbN) __oob($t135);
__st64($__hbM, $t135, $t136);
$t137 = f812($l1, $l6, $l5, ($l3 + 120) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, ($l3 + 132) & 0xFFFFFFFF);
$l1 = $t137;
$t138 = $l0; $t139 = 33; if ($t138 + 1 > $__hbN) __oob($t138);
$__hbM[$t138] = chr($t139 & 255);
$t140 = $l0 + 4; $t141 = $l1; if ($t140 + 4 > $__hbN) __oob($t140);
$__hbM[$t140] = chr($t141 & 255); $__hbM[$t140 + 1] = chr(($t141 >> 8) & 255); $__hbM[$t140 + 2] = chr(($t141 >> 16) & 255); $__hbM[$t140 + 3] = chr(($t141 >> 24) & 255);
break 2;
} while (false);
f2988(1071532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l3 + 160) & 0xFFFFFFFF;
}

function f1402($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l4;
f2542(($l4 + 88) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 88; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l4 + 92; if ($t1 + 4 > $__hbN) __oob($t1);
f2784(($l4 + 80) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], $l2, $l3);
do {
$t2 = $l4 + 84; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l5 === 0);
if ($t3) { break 1; }
do {
do {
do {
$t4 = $l4 + 80; if ($t4 + 4 > $__hbN) __oob($t4);
$l2 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2; if ($t5 + 1 > $__hbN) __oob($t5);
$l3 = ord($__hbM[$t5]);
$t6 = ($l3 === 33);
if ($t6) { break 1; }
$t7 = ($l3 === 42);
if ($t7) { break 2; }
break 3;
} while (false);
$t8 = $l1 + 15; $t9 = 1; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
break 3;
} while (false);
$t10 = $l1 + 12; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) === 0);
if ($t11) { break 1; }
$l6 = ($l2 + $l5) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
$t12 = ($l5 === $l3);
if ($t12) { break 3; }
$l7 = ($l2 + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t13 = $l7; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = ((ord($__hbM[$t13])) === 42);
if ($t14) { continue 1; }
break;
}
do {
$t15 = ($l5 < 9);
if ($t15) { break 1; }
$t16 = $l4 + 108; $t17 = 64; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
$t18 = $l4 + 100; $t19 = $l2; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 96; $t21 = $l2; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 104; $t23 = ($l6 + 4294967288) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
while (true) {
f1403(($l4 + 72) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$t24 = $l4 + 72; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = ((unpack('V', $__hbM, $t24)[1]) !== 1);
if ($t25) { break 2; }
do {
do {
do {
$t26 = $l4 + 76; if ($t26 + 4 > $__hbN) __oob($t26);
$l3 = ((unpack('V', $__hbM, $t26)[1]) + $l2) & 0xFFFFFFFF;
$t27 = (($l3 + 1) & 0xFFFFFFFF); if ($t27 + 1 > $__hbN) __oob($t27);
$t28 = ((ord($__hbM[$t27])) + 4294967188) & 0xFFFFFFFF;
if ($t28 === 0) { break 2; } elseif ($t28 === 1) { continue 4; } elseif ($t28 === 2) { continue 4; } elseif ($t28 === 3) { continue 4; } elseif ($t28 === 4) { break 1; } else { continue 4; }
} while (false);
$t29 = (($l3 + 2) & 0xFFFFFFFF); if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = (($l3 + 8) & 0xFFFFFFFF); if ($t30 + 1 > $__hbN) __oob($t30);
$t31 = (($l3 + 6) & 0xFFFFFFFF); if ($t31 + 2 > $__hbN) __oob($t31);
$t32 = (((unpack('V', $__hbM, $t29)[1]) | (((ord($__hbM[$t30])) << (48 & 63)) | (((ord($__hbM[$t31]) | (ord($__hbM[$t31 + 1]) << 8))) << (32 & 63)))) !== 28559206348186994);
if ($t32) { continue 3; }
break 2;
} while (false);
$t33 = (($l3 + 2) & 0xFFFFFFFF); if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = (($l3 + 6) & 0xFFFFFFFF); if ($t34 + 2 > $__hbN) __oob($t34);
$t35 = (((unpack('V', $__hbM, $t33)[1]) | (((ord($__hbM[$t34]) | (ord($__hbM[$t34 + 1]) << 8))) << (32 & 63))) !== 111546447782761);
if ($t35) { continue 2; }
} while (false);
break;
}
$t36 = $l1 + 15; $t37 = 3; if ($t36 + 1 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255);
break 3;
} while (false);
$t38 = $l1 + 15; $t39 = 2; if ($t38 + 1 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255);
break 2;
} while (false);
$l3 = 0;
do {
do {
do {
do {
while (true) {
$t40 = ($l5 === $l3);
if ($t40) { break 6; }
do {
do {
$l6 = ($l2 + $l3) & 0xFFFFFFFF;
$t41 = $l6; if ($t41 + 1 > $__hbN) __oob($t41);
$l7 = ord($__hbM[$t41]);
$t42 = ((($l7 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t42) { break 1; }
$t43 = ((($l7 + 4294967284) & 0xFFFFFFFF) < 2);
if ($t43) { break 1; }
do {
do {
$t44 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t44 === 0) { break 3; } elseif ($t44 === 1) { break 2; } elseif ($t44 === 2) { break 2; } elseif ($t44 === 3) { break 8; } else { break 1; }
} while (false);
do {
$t45 = ($l7 + 4294967178) & 0xFFFFFFFF;
if ($t45 === 0) { break 4; } elseif ($t45 === 1) { break 7; } else { break 1; }
} while (false);
$t46 = ($l7 === 64);
if ($t46) { break 5; }
$t47 = ($l7 === 99);
if ($t47) { break 3; }
$t48 = ($l7 === 105);
if ($t48) { break 3; }
$t49 = ($l7 === 110);
if ($t49) { break 3; }
} while (false);
$t50 = ($l5 < 9);
if ($t50) { break 8; }
$t51 = $l4 + 108; $t52 = 64; if ($t51 + 1 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255);
$t53 = $l4 + 100; $t54 = $l2; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l4 + 96; $t56 = $l2; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l4 + 104; $t58 = ((($l2 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
while (true) {
f1403($l4, ($l4 + 96) & 0xFFFFFFFF);
$t59 = $l4; if ($t59 + 4 > $__hbN) __oob($t59);
$t60 = ((unpack('V', $__hbM, $t59)[1]) !== 1);
if ($t60) { break 9; }
do {
do {
do {
$t61 = $l4 + 4; if ($t61 + 4 > $__hbN) __oob($t61);
$l3 = ((unpack('V', $__hbM, $t61)[1]) + $l2) & 0xFFFFFFFF;
$t62 = (($l3 + 1) & 0xFFFFFFFF); if ($t62 + 1 > $__hbN) __oob($t62);
$t63 = ((ord($__hbM[$t62])) + 4294967188) & 0xFFFFFFFF;
if ($t63 === 0) { break 2; } elseif ($t63 === 1) { continue 4; } elseif ($t63 === 2) { continue 4; } elseif ($t63 === 3) { continue 4; } elseif ($t63 === 4) { break 1; } else { continue 4; }
} while (false);
$t64 = (($l3 + 2) & 0xFFFFFFFF); if ($t64 + 4 > $__hbN) __oob($t64);
$t65 = (($l3 + 8) & 0xFFFFFFFF); if ($t65 + 1 > $__hbN) __oob($t65);
$t66 = (($l3 + 6) & 0xFFFFFFFF); if ($t66 + 2 > $__hbN) __oob($t66);
$t67 = (((unpack('V', $__hbM, $t64)[1]) | (((ord($__hbM[$t65])) << (48 & 63)) | (((ord($__hbM[$t66]) | (ord($__hbM[$t66 + 1]) << 8))) << (32 & 63)))) !== 28559206348186994);
if ($t67) { continue 3; }
break 2;
} while (false);
$t68 = (($l3 + 2) & 0xFFFFFFFF); if ($t68 + 4 > $__hbN) __oob($t68);
$t69 = (($l3 + 6) & 0xFFFFFFFF); if ($t69 + 2 > $__hbN) __oob($t69);
$t70 = (((unpack('V', $__hbM, $t68)[1]) | (((ord($__hbM[$t69]) | (ord($__hbM[$t69 + 1]) << 8))) << (32 & 63))) !== 111546447782761);
if ($t70) { continue 2; }
} while (false);
break;
}
$t71 = $l1 + 15; $t72 = 1; if ($t71 + 1 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255);
break 8;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f678(($l4 + 64) & 0xFFFFFFFF, $l3, $l2, $l5, 1071800);
do {
$t73 = $l4 + 64; if ($t73 + 4 > $__hbN) __oob($t73);
$l7 = unpack('V', $__hbM, $t73)[1];
$t74 = $l4 + 68; if ($t74 + 4 > $__hbN) __oob($t74);
$l6 = unpack('V', $__hbM, $t74)[1];
$t75 = f2838($l7, $l6, 1071816, 9);
$t76 = $t75;
if ($t76) { break 1; }
$t77 = f2838($l7, $l6, 1071825, 9);
$t78 = $t77;
if ($t78) { break 1; }
$t79 = f2838($l7, $l6, 1071834, 13);
$t80 = $t79;
if ($t80) { break 1; }
$t81 = f2838($l7, $l6, 1071847, 15);
$t82 = ($t81 === 0);
if ($t82) { break 5; }
} while (false);
$t83 = $l1 + 15; $t84 = 8; if ($t83 + 1 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255);
break 5;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t85 = ($l3 >= $l5);
if ($t85) { break 4; }
f678(($l4 + 48) & 0xFFFFFFFF, $l3, $l2, $l5, 1071708);
do {
$t86 = $l4 + 48; if ($t86 + 4 > $__hbN) __oob($t86);
$t87 = $l4 + 52; if ($t87 + 4 > $__hbN) __oob($t87);
$t88 = f2838(unpack('V', $__hbM, $t86)[1], unpack('V', $__hbM, $t87)[1], 1071724, 4);
$t89 = $t88;
if ($t89) { break 1; }
f678(($l4 + 40) & 0xFFFFFFFF, $l3, $l2, $l5, 1071728);
do {
$t90 = $l4 + 40; if ($t90 + 4 > $__hbN) __oob($t90);
$t91 = $l4 + 44; if ($t91 + 4 > $__hbN) __oob($t91);
$t92 = f2838(unpack('V', $__hbM, $t90)[1], unpack('V', $__hbM, $t91)[1], 1071744, 7);
$t93 = $t92;
if ($t93) { break 1; }
f678(($l4 + 32) & 0xFFFFFFFF, $l3, $l2, $l5, 1071752);
$t94 = $l4 + 32; if ($t94 + 4 > $__hbN) __oob($t94);
$t95 = $l4 + 36; if ($t95 + 4 > $__hbN) __oob($t95);
$t96 = f2838(unpack('V', $__hbM, $t94)[1], unpack('V', $__hbM, $t95)[1], 1071768, 8);
$t97 = ($t96 === 0);
if ($t97) { break 5; }
} while (false);
$t98 = $l1 + 15; $t99 = 1; if ($t98 + 1 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255);
break 5;
} while (false);
$t100 = $l1 + 15; $t101 = 7; if ($t100 + 1 > $__hbN) __oob($t100);
$__hbM[$t100] = chr($t101 & 255);
break 4;
} while (false);
f678(($l4 + 56) & 0xFFFFFFFF, $l3, $l2, $l5, 1071776);
$t102 = $l4 + 56; if ($t102 + 4 > $__hbN) __oob($t102);
$t103 = $l4 + 60; if ($t103 + 4 > $__hbN) __oob($t103);
$t104 = f2838(unpack('V', $__hbM, $t102)[1], unpack('V', $__hbM, $t103)[1], 1071792, 7);
$t105 = ($t104 === 0);
if ($t105) { break 2; }
$t106 = ((($l3 + 7) & 0xFFFFFFFF) >= $l5);
if ($t106) { break 2; }
$t107 = (($l6 + 7) & 0xFFFFFFFF); if ($t107 + 1 > $__hbN) __oob($t107);
$t108 = (((((ord($__hbM[$t107])) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t108) { break 2; }
$t109 = $l1 + 15; $t110 = 6; if ($t109 + 1 > $__hbN) __oob($t109);
$__hbM[$t109] = chr($t110 & 255);
break 3;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
do {
$t111 = ($l3 >= $l5);
if ($t111) { break 1; }
f678(($l4 + 24) & 0xFFFFFFFF, $l3, $l2, $l5, 1071864);
$t112 = $l4 + 24; if ($t112 + 4 > $__hbN) __oob($t112);
$t113 = $l4 + 28; if ($t113 + 4 > $__hbN) __oob($t113);
$t114 = f2838(unpack('V', $__hbM, $t112)[1], unpack('V', $__hbM, $t113)[1], 1071880, 2);
$t115 = ($t114 === 0);
if ($t115) { break 1; }
f678(($l4 + 16) & 0xFFFFFFFF, ($l3 + 2) & 0xFFFFFFFF, $l2, $l5, 1071884);
do {
$t116 = $l4 + 16; if ($t116 + 4 > $__hbN) __oob($t116);
$l3 = unpack('V', $__hbM, $t116)[1];
$t117 = $l4 + 20; if ($t117 + 4 > $__hbN) __oob($t117);
$l7 = unpack('V', $__hbM, $t117)[1];
$t118 = f2838($l3, $l7, 1071900, 6);
$t119 = $t118;
if ($t119) { break 1; }
$t120 = f2838($l3, $l7, 1071906, 17);
$t121 = ($t120 === 0);
if ($t121) { break 2; }
$t122 = $l0 + 31; $t123 = 1; if ($t122 + 1 > $__hbN) __oob($t122);
$__hbM[$t122] = chr($t123 & 255);
$t124 = $l1 + 15; $t125 = 5; if ($t124 + 1 > $__hbN) __oob($t124);
$__hbM[$t124] = chr($t125 & 255);
break 3;
} while (false);
$t126 = $l0 + 30; $t127 = 1; if ($t126 + 1 > $__hbN) __oob($t126);
$__hbM[$t126] = chr($t127 & 255);
$t128 = $l1 + 15; $t129 = 4; if ($t128 + 1 > $__hbN) __oob($t128);
$__hbM[$t128] = chr($t129 & 255);
break 2;
} while (false);
$t130 = ($l5 < 9);
if ($t130) { break 1; }
$t131 = $l4 + 108; $t132 = 64; if ($t131 + 1 > $__hbN) __oob($t131);
$__hbM[$t131] = chr($t132 & 255);
$t133 = $l4 + 100; $t134 = $l2; if ($t133 + 4 > $__hbN) __oob($t133);
$__hbM[$t133] = chr($t134 & 255); $__hbM[$t133 + 1] = chr(($t134 >> 8) & 255); $__hbM[$t133 + 2] = chr(($t134 >> 16) & 255); $__hbM[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l4 + 96; $t136 = $l2; if ($t135 + 4 > $__hbN) __oob($t135);
$__hbM[$t135] = chr($t136 & 255); $__hbM[$t135 + 1] = chr(($t136 >> 8) & 255); $__hbM[$t135 + 2] = chr(($t136 >> 16) & 255); $__hbM[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l4 + 104; $t138 = ((($l2 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF; if ($t137 + 4 > $__hbN) __oob($t137);
$__hbM[$t137] = chr($t138 & 255); $__hbM[$t137 + 1] = chr(($t138 >> 8) & 255); $__hbM[$t137 + 2] = chr(($t138 >> 16) & 255); $__hbM[$t137 + 3] = chr(($t138 >> 24) & 255);
while (true) {
f1403(($l4 + 8) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$t139 = $l4 + 8; if ($t139 + 4 > $__hbN) __oob($t139);
$t140 = ((unpack('V', $__hbM, $t139)[1]) !== 1);
if ($t140) { break 2; }
do {
do {
do {
$t141 = $l4 + 12; if ($t141 + 4 > $__hbN) __oob($t141);
$l3 = ((unpack('V', $__hbM, $t141)[1]) + $l2) & 0xFFFFFFFF;
$t142 = (($l3 + 1) & 0xFFFFFFFF); if ($t142 + 1 > $__hbN) __oob($t142);
$t143 = ((ord($__hbM[$t142])) + 4294967188) & 0xFFFFFFFF;
if ($t143 === 0) { break 2; } elseif ($t143 === 1) { continue 4; } elseif ($t143 === 2) { continue 4; } elseif ($t143 === 3) { continue 4; } elseif ($t143 === 4) { break 1; } else { continue 4; }
} while (false);
$t144 = (($l3 + 2) & 0xFFFFFFFF); if ($t144 + 4 > $__hbN) __oob($t144);
$t145 = (($l3 + 8) & 0xFFFFFFFF); if ($t145 + 1 > $__hbN) __oob($t145);
$t146 = (($l3 + 6) & 0xFFFFFFFF); if ($t146 + 2 > $__hbN) __oob($t146);
$t147 = (((unpack('V', $__hbM, $t144)[1]) | (((ord($__hbM[$t145])) << (48 & 63)) | (((ord($__hbM[$t146]) | (ord($__hbM[$t146 + 1]) << 8))) << (32 & 63)))) === 28559206348186994);
if ($t147) { break 2; }
continue 3;
} while (false);
$t148 = (($l3 + 2) & 0xFFFFFFFF); if ($t148 + 4 > $__hbN) __oob($t148);
$t149 = (($l3 + 6) & 0xFFFFFFFF); if ($t149 + 2 > $__hbN) __oob($t149);
$t150 = (((unpack('V', $__hbM, $t148)[1]) | (((ord($__hbM[$t149]) | (ord($__hbM[$t149 + 1]) << 8))) << (32 & 63))) !== 111546447782761);
if ($t150) { continue 2; }
} while (false);
break;
}
$t151 = $l1 + 15; $t152 = 1; if ($t151 + 1 > $__hbN) __oob($t151);
$__hbM[$t151] = chr($t152 & 255);
} while (false);
$t153 = $l0 + 4; if ($t153 + 4 > $__hbN) __oob($t153);
$l2 = unpack('V', $__hbM, $t153)[1];
do {
do {
$t154 = $l0 + 8; if ($t154 + 4 > $__hbN) __oob($t154);
$l3 = unpack('V', $__hbM, $t154)[1];
$t155 = ($l3 === 0);
if ($t155) { break 1; }
$l5 = ((($l2 + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$t156 = ($l5 === 0);
if ($t156) { break 1; }
$t157 = $l1; if ($t157 + 4 > $__hbN) __oob($t157);
$t158 = $l5; if ($t158 + 4 > $__hbN) __oob($t158);
$t159 = ((unpack('V', $__hbM, $t157)[1]) <= (unpack('V', $__hbM, $t158)[1]));
if ($t159) { break 2; }
} while (false);
$t160 = $l1 + 14; if ($t160 + 1 > $__hbN) __oob($t160);
$t161 = $l0 + 29; if ($t161 + 1 > $__hbN) __oob($t161);
$l7 = ((ord($__hbM[$t160])) & 4294967294) | (ord($__hbM[$t161]));
$t162 = $l1 + 14; $t163 = $l7; if ($t162 + 1 > $__hbN) __oob($t162);
$__hbM[$t162] = chr($t163 & 255);
$l5 = 0;
do {
$t164 = $l1 + 12; if ($t164 + 1 > $__hbN) __oob($t164);
$t165 = ord($__hbM[$t164]);
if ($t165) { break 1; }
$t166 = $l1 + 14; $t167 = $l7 | 2; if ($t166 + 1 > $__hbN) __oob($t166);
$__hbM[$t166] = chr($t167 & 255);
do {
$t168 = $l0 + 28; if ($t168 + 1 > $__hbN) __oob($t168);
$t169 = ord($__hbM[$t168]);
if ($t169) { break 1; }
$t170 = $l0 + 32; if ($t170 + 1 > $__hbN) __oob($t170);
$l5 = ord($__hbM[$t170]);
$t171 = ($l5 === 103);
if ($t171) { break 1; }
$t172 = ($l5 === 110);
if ($t172) { break 1; }
$t173 = $l0 + 24; $t174 = ($l3 + 1) & 0xFFFFFFFF; if ($t173 + 4 > $__hbN) __oob($t173);
$__hbM[$t173] = chr($t174 & 255); $__hbM[$t173 + 1] = chr(($t174 >> 8) & 255); $__hbM[$t173 + 2] = chr(($t174 >> 16) & 255); $__hbM[$t173 + 3] = chr(($t174 >> 24) & 255);
} while (false);
$l5 = 1;
$t175 = $l0 + 28; $t176 = 1; if ($t175 + 1 > $__hbN) __oob($t175);
$__hbM[$t175] = chr($t176 & 255);
} while (false);
$t177 = $l0 + 29; $t178 = $l5; if ($t177 + 1 > $__hbN) __oob($t177);
$__hbM[$t177] = chr($t178 & 255);
do {
$t179 = $l0; if ($t179 + 4 > $__hbN) __oob($t179);
$t180 = ($l3 !== (unpack('V', $__hbM, $t179)[1]));
if ($t180) { break 1; }
f1330($l0);
$t181 = $l0 + 4; if ($t181 + 4 > $__hbN) __oob($t181);
$l2 = unpack('V', $__hbM, $t181)[1];
} while (false);
$t182 = $l1; if ($t182 + 8 > $__hbN) __oob($t182);
$l8 = unpack('P', $__hbM, $t182)[1];
$l2 = ($l2 + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t183 = $l1 + 8; if ($t183 + 8 > $__hbN) __oob($t183);
$t184 = $l2 + 8; $t185 = unpack('P', $__hbM, $t183)[1]; if ($t184 + 8 > $__hbN) __oob($t184);
__st64($__hbM, $t184, $t185);
$t186 = $l2; $t187 = $l8; if ($t186 + 8 > $__hbN) __oob($t186);
__st64($__hbM, $t186, $t187);
$t188 = $l0 + 8; $t189 = ($l3 + 1) & 0xFFFFFFFF; if ($t188 + 4 > $__hbN) __oob($t188);
$__hbM[$t188] = chr($t189 & 255); $__hbM[$t188 + 1] = chr(($t189 >> 8) & 255); $__hbM[$t188 + 2] = chr(($t189 >> 16) & 255); $__hbM[$t188 + 3] = chr(($t189 >> 24) & 255);
} while (false);
$__hbG0 = ($l4 + 112) & 0xFFFFFFFF;
}

function f1403($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
f1407(($l2 + 8) & 0xFFFFFFFF, ord($__hbM[$t0]), unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1]);
$l3 = 1;
do {
do {
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (unpack('V', $__hbM, $t3)[1]) & 1;
if ($t4) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f1468($l4, unpack('V', $__hbM, $t6)[1]);
$l5 = $t7;
$t8 = $l1 + 4; $t9 = ($l4 + 1) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
$t10 = $l0 + 4; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l3; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1404($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
f2834($l0, $l1, $l2 >> (2 & 31));
do {
$l3 = $l2 & 3;
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l4 = $l2 & 60;
$l1 = ($l1 + $l4) & 0xFFFFFFFF;
$l0 = ($l0 + $l4) & 0xFFFFFFFF;
do {
do {
$t1 = ($l3 !== 1);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t2 = $l0; if ($t2 + 2 > $__hbN) __oob($t2);
$l3 = (ord($__hbM[$t2]) | (ord($__hbM[$t2 + 1]) << 8));
$t3 = $l1; if ($t3 + 2 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = (ord($__hbM[$t3]) | (ord($__hbM[$t3 + 1]) << 8)); if ($t4 + 2 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255);
$t6 = $l1; $t7 = $l3; if ($t6 + 2 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = (($l2 & 1) === 0);
if ($t8) { break 2; }
$l2 = 2;
} while (false);
$l0 = ($l0 + $l2) & 0xFFFFFFFF;
$t9 = $l0; if ($t9 + 1 > $__hbN) __oob($t9);
$l3 = ord($__hbM[$t9]);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
$t10 = $l2; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = ord($__hbM[$t10]); if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$t13 = $l2; $t14 = $l3; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
} while (false);
}

function f1405($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
do {
do {
$t0 = $l2; if ($t0 + 8 > $__hbN) __oob($t0);
$l4 = (unpack('P', $__hbM, $t0)[1]) & -9187201950435737472;
$t1 = (((int)(($l4 === 0))) === 0);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t2 = $l3; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = (((unpack('V', $__hbM, $t2)[1]) + ((((__ctz64($l4)) & 0xFFFFFFFF)) >> (3 & 31))) & 0xFFFFFFFF) & (unpack('V', $__hbM, $t3)[1]);
$l2 = 1;
} while (false);
$t4 = $l0 + 4; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
}

function f1406($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
do {
$t0 = ($l2 >= $l1);
if ($t0) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t1 = ($l3 >= $l1);
if ($t1) { break 2; }
$l4 = ($l2 + 2) & 0xFFFFFFFF;
$t2 = ($l4 >= $l1);
if ($t2) { break 3; }
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t3 = ($l5 < $l1);
if ($t3) { break 4; }
f2967($l5, $l1, 1071988);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l2, $l1, 1071940);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l3, $l1, 1071956);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l4, $l1, 1071972);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = (($l0 + $l3) & 0xFFFFFFFF); if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = (($l0 + $l2) & 0xFFFFFFFF); if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (($l0 + $l4) & 0xFFFFFFFF); if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = (($l0 + $l5) & 0xFFFFFFFF); if ($t7 + 1 > $__hbN) __oob($t7);
return (((((ord($__hbM[$t4])) << (8 & 31)) & 0xFFFFFFFF) | (ord($__hbM[$t5]))) | (((ord($__hbM[$t6])) << (16 & 31)) & 0xFFFFFFFF)) | (((ord($__hbM[$t7])) << (24 & 31)) & 0xFFFFFFFF);
}

function f1407($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = 0;
do {
do {
$t0 = ($l2 < $l3);
if ($t0) { break 1; }
break 2;
} while (false);
do {
do {
$t1 = f1468($l3, $l2);
$l5 = $t1;
$t2 = ($l5 > 3);
if ($t2) { break 1; }
$l1 = $l1 & 255;
while (true) {
$t3 = ($l2 >= $l3);
if ($t3) { break 4; }
$t4 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ($l1 === (ord($__hbM[$t4])));
if ($t5) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t6 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$l6 = __mul32(($l1 & 255), 16843009);
$l7 = (unpack('V', $__hbM, $t6)[1]) ^ $l6;
$t7 = (((((16843008 - $l7) & 0xFFFFFFFF) | $l7) & 2155905152) === 2155905152);
if ($t7) { break 1; }
$l1 = $l1 & 255;
while (true) {
$t8 = ($l2 >= $l3);
if ($t8) { break 4; }
$t9 = $l2; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ($l1 === (ord($__hbM[$t9])));
if ($t10) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = (($l2 & 4294967292) + 4) & 0xFFFFFFFF;
do {
$t11 = ($l5 > 8);
if ($t11) { break 1; }
$l1 = $l1 & 255;
while (true) {
$t12 = ($l2 >= $l3);
if ($t12) { break 4; }
$t13 = $l2; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = ($l1 === (ord($__hbM[$t13])));
if ($t14) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l3 + 4294967288) & 0xFFFFFFFF;
do {
while (true) {
$t15 = ($l2 > $l7);
if ($t15) { break 2; }
$t16 = $l2; if ($t16 + 4 > $__hbN) __oob($t16);
$l5 = (unpack('V', $__hbM, $t16)[1]) ^ $l6;
$t17 = (((((16843008 - $l5) & 0xFFFFFFFF) | $l5) & 2155905152) !== 2155905152);
if ($t17) { break 2; }
$t18 = (($l2 + 4) & 0xFFFFFFFF); if ($t18 + 4 > $__hbN) __oob($t18);
$l5 = (unpack('V', $__hbM, $t18)[1]) ^ $l6;
$t19 = (((((16843008 - $l5) & 0xFFFFFFFF) | $l5) & 2155905152) !== 2155905152);
if ($t19) { break 2; }
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l1 & 255;
while (true) {
$t20 = ($l2 >= $l3);
if ($t20) { break 3; }
$t21 = $l2; if ($t21 + 1 > $__hbN) __oob($t21);
$t22 = ($l1 === (ord($__hbM[$t21])));
if ($t22) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
} while (false);
$t23 = $l0 + 4; $t24 = $l2; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = $l4; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
}

function f1408($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$l0 = ord($__hbM[$t0]);
$t1 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1093440; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 1093424; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = f2980($l1, unpack('V', $__hbM, $t1)[1], ord($__hbM[$t2]));
return $t3;
}

function f1409($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
$t1 = $l3 + 18; $t2 = $l2; if ($t1 + 2 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255);
do {
$t3 = (($l2 & 65535) === 0);
if ($t3) { break 1; }
$t4 = $l3 + 36; $t5 = 0; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = $l3 + 34; $t7 = $l2; if ($t6 + 2 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = $l3 + 32; $t9 = $l2; if ($t8 + 2 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255);
$t10 = $l3 + 24; $t11 = 17; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l3 + 20; $t13 = 1071012; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$l2 = 2;
while (true) {
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
f1429(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t14 = $l3 + 8; if ($t14 + 2 > $__hbN) __oob($t14);
$t15 = ((ord($__hbM[$t14]) | (ord($__hbM[$t14 + 1]) << 8))) & 1;
if ($t15) { continue 1; }
break;
}
do {
$t16 = $l2;
if ($t16) { break 1; }
$t17 = $l3 + 44; $t18 = 25; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 40; $t20 = ($l3 + 18) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
f743(($l3 + 20) & 0xFFFFFFFF, 1063734, ($l3 + 40) & 0xFFFFFFFF);
$t21 = f2765($l0, ($l3 + 20) & 0xFFFFFFFF);
$l0 = $t21;
break 3;
} while (false);
$t22 = $l3 + 44; $t23 = 25; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 40; $t25 = ($l3 + 18) & 0xFFFFFFFF; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
f743(($l3 + 20) & 0xFFFFFFFF, 1049529, ($l3 + 40) & 0xFFFFFFFF);
$t26 = f2765($l0, ($l3 + 20) & 0xFFFFFFFF);
$l0 = $t26;
break 2;
} while (false);
$t27 = f2633($l0, 1089408, 30);
$l0 = $t27;
} while (false);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
}

function f1410($l0, $l1) {
$t0 = f447(1074370, 27);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1411($l0, $l1) {
$t0 = f447(1076553, 87);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1412($l0, $l1) {
$t0 = f447(1079468, 33);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1413($l0, $l1) {
$t0 = f447(1082791, 59);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1082850, 31);
return $t2;
}

function f1414($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$l0 = (ord($__hbM[$t0])) ^ 128;
$t1 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1092400; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 1092144; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = f2980($l1, unpack('V', $__hbM, $t1)[1], ord($__hbM[$t2]));
return $t3;
}

