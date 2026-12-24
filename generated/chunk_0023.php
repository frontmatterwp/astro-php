<?php
namespace AstroPHP\Internal\Generated;
function f744($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 416) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 255;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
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
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l5 = (((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255;
$t2 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 5; } else { break 1; }
} while (false);
$t3 = ($l5 === 0);
if ($t3) { break 14; }
$t4 = ($l5 === 167);
if ($t4) { break 2; }
} while (false);
f337($l1);
f744($l2, $l1);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l3 = ord($__astroPHP_M[$t6]);
break 13;
} while (false);
$l3 = 0;
$t7 = f745($l1);
$l4 = $t7;
break 12;
} while (false);
f346(($l2 + 160) & 0xFFFFFFFF, $l1);
f337($l1);
$l5 = ($l11 & 0xFFFFFFFF);
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l6 = ((unpack('P', $__astroPHP_M, $t8)[1]) & 0xFFFFFFFF);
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
f243($l1);
f376(($l2 + 160) & 0xFFFFFFFF);
$l3 = 255;
break 13;
} while (false);
$t13 = $l1 + 548; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l1 + 304; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 308; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
f746(($l2 + 152) & 0xFFFFFFFF, $l6, unpack('V', $__astroPHP_M, $t14)[1], unpack('V', $__astroPHP_M, $t15)[1]);
do {
$t16 = $l2 + 152; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l3 === 0);
if ($t17) { break 1; }
$t18 = $l2 + 156; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l7 = unpack('V', $__astroPHP_M, $t18)[1];
f2612(($l2 + 144) & 0xFFFFFFFF, $l3, $l7, 1064964, 3);
do {
$t19 = $l2 + 144; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l4 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l4 === 0);
if ($t20) { break 1; }
$t21 = $l2 + 148; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l7 = unpack('V', $__astroPHP_M, $t21)[1];
f396(($l2 + 136) & 0xFFFFFFFF, $l4, $l7, 1064984, 3);
$t22 = $l2 + 136; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = (((unpack('V', $__astroPHP_M, $t22)[1]) & 1) === 0);
if ($t23) { break 2; }
do {
$t24 = $l2 + 140; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l3 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l3 === 0);
if ($t25) { break 1; }
do {
$t26 = ($l3 < $l7);
if ($t26) { break 1; }
$t27 = ($l3 === $l7);
if ($t27) { break 2; }
break 17;
} while (false);
$t28 = (($l4 + $l3) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = (__s32((__s8_32(ord($__astroPHP_M[$t28])))) <= __s32(4294967231));
if ($t29) { break 16; }
} while (false);
$t30 = $l1 + 544; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l6 = ((($l6 + $l3) & 0xFFFFFFFF) + 6) & 0xFFFFFFFF;
$t31 = f406(unpack('V', $__astroPHP_M, $t30)[1], $l5, $l6, $l4, $l3);
$l4 = $t31;
$t32 = $l1 + 48; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l1 + 56; $t34 = ((unpack('V', $__astroPHP_M, $t32)[1]) + $l6) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
f747(($l2 + 256) & 0xFFFFFFFF, $l1);
$t35 = $l2 + 264; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l11 = unpack('P', $__astroPHP_M, $t35)[1];
$t36 = $l2 + 256; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$l12 = unpack('P', $__astroPHP_M, $t36)[1];
$l3 = 7;
break 12;
} while (false);
f397(($l2 + 128) & 0xFFFFFFFF, $l3, $l7);
$t37 = $l2 + 128; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = (unpack('V', $__astroPHP_M, $t37)[1]) & 1;
if ($t38) { break 10; }
} while (false);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f337($l1);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t39 = $l1 + 296; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$l3 = ord($__astroPHP_M[$t39]);
$t40 = ((($l3 + 4294967184) & 0xFFFFFFFF) < 2);
if ($t40) { break 1; }
$t41 = ($l3 === 0);
if ($t41) { break 5; }
$t42 = ($l3 !== 130);
if ($t42) { continue 4; }
break 3;
} while (false);
f337($l1);
do {
$t43 = $l1 + 296; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l3 = ord($__astroPHP_M[$t43]);
$t44 = ($l3 !== 112);
if ($t44) { break 1; }
f337($l1);
$t45 = $l1 + 296; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$l3 = ord($__astroPHP_M[$t45]);
} while (false);
$t46 = (($l3 & 255) !== 130);
if ($t46) { continue 1; }
break;
}
} while (false);
break;
}
f337($l1);
} while (false);
f744(($l2 + 72) & 0xFFFFFFFF, $l1);
$t47 = $l2 + 76; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l4 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l2 + 72; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$l3 = ord($__astroPHP_M[$t48]);
break 11;
} while (false);
$t49 = $l1 + 304; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l1 + 288; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l11 = unpack('P', $__astroPHP_M, $t50)[1];
$l3 = ($l11 & 0xFFFFFFFF);
$t51 = f2825(((unpack('V', $__astroPHP_M, $t49)[1]) + $l3) & 0xFFFFFFFF, ((((__shru64($l11, 32)) & 0xFFFFFFFF)) - $l3) & 0xFFFFFFFF, 1065272, 6);
$t52 = ($t51 === 0);
if ($t52) { break 7; }
$t53 = $l1 + 288; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 304; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l1 + 308; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
f746(($l2 + 64) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t53)[1]) + 6) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t54)[1], unpack('V', $__astroPHP_M, $t55)[1]);
$t56 = $l2 + 64; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l3 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = ($l3 === 0);
if ($t57) { break 7; }
$t58 = $l2 + 68; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l4 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l2 + 256; $t60 = $l3; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2 + 260; $t62 = ($l3 + $l4) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = f748(($l2 + 256) & 0xFFFFFFFF);
$l4 = $t63;
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$t64 = ($l3 <= 14);
if ($t64) { break 4; }
break 5;
} while (false);
f337($l1);
$l4 = ($l11 & 0xFFFFFFFF);
do {
$t65 = f334($l1, 102);
$t66 = $t65;
if ($t66) { break 1; }
$l3 = 3;
$t67 = f749($l1, $l4, 1);
$l4 = $t67;
break 11;
} while (false);
$l3 = 4;
$t68 = f750($l1, $l4);
$l4 = $t68;
break 10;
} while (false);
$l3 = 2;
$t69 = f751($l1, $l5, 1);
$l4 = $t69;
break 8;
} while (false);
__copy($__astroPHP_M, ($l2 + 256) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 80);
f348($l1, ($l2 + 256) & 0xFFFFFFFF);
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
f337($l1);
f752(($l2 + 240) & 0xFFFFFFFF, $l1);
f2604(($l2 + 56) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF);
$t73 = $l2 + 56; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l2 + 60; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = f753(unpack('V', $__astroPHP_M, $t73)[1], unpack('V', $__astroPHP_M, $t74)[1]);
$l4 = $t75;
do {
do {
do {
do {
$t76 = $l1 + 296; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$l3 = ord($__astroPHP_M[$t76]);
$t77 = ($l3 === 130);
if ($t77) { break 1; }
$t78 = ($l3 !== 141);
if ($t78) { break 2; }
f337($l1);
do {
$t79 = $l1 + 296; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$t80 = ((ord($__astroPHP_M[$t79])) !== 130);
if ($t80) { break 1; }
f337($l1);
} while (false);
$t81 = $l1 + 548; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l3 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l4;
if ($t82) { break 3; }
f2786(($l2 + 48) & 0xFFFFFFFF, $l3);
$t83 = $l2 + 340; $t84 = 4294967295; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l2 + 332; $t86 = 0; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l2 + 324; $t88 = 4; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l2 + 316; $t90 = 0; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2 + 308; $t92 = 4; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l2 + 296; $t94 = 0; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l2 + 280; $t96 = 0; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 272; $t98 = 4; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = $l2 + 264; $t100 = 1; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
__st64($__astroPHP_M, $t99, $t100);
$t101 = $l1 + 540; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = $l2 + 348; $t103 = unpack('V', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 544; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l4 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = $l2 + 336; $t106 = $l4; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l2 + 320; $t108 = $l4; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l2 + 284; $t110 = $l4; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l2 + 48; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
$t112 = $l2 + 256; $t113 = unpack('P', $__astroPHP_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
__st64($__astroPHP_M, $t112, $t113);
$t114 = f754($l4, $l5, $l3, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t114;
$t115 = $l2 + 388; $t116 = -4294967290; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
__st64($__astroPHP_M, $t115, $t116);
$t117 = $l2 + 384; $t118 = 1065272; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l2 + 380; $t120 = ($l5 + 7) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l2 + 376; $t122 = ($l5 + 1) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = f425($l1, ($l2 + 376) & 0xFFFFFFFF);
$l6 = $t123;
$t124 = $l1 + 544; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l7 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = $l2 + 248; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
$t126 = $l2 + 360; $t127 = unpack('P', $__astroPHP_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
__st64($__astroPHP_M, $t126, $t127);
$t128 = $l2 + 240; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
$t129 = $l2 + 352; $t130 = unpack('P', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
$t131 = f411($l7, $l5, $l3, 0, $l6, 0, ($l2 + 352) & 0xFFFFFFFF);
$l6 = $t131;
$t132 = $l1 + 544; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l1 = unpack('V', $__astroPHP_M, $t132)[1];
f417(($l2 + 352) & 0xFFFFFFFF, $l1, 5, $l4);
$t133 = f405($l1, $l5, $l3, $l6, ($l2 + 352) & 0xFFFFFFFF, 0);
$l4 = $t133;
break 4;
} while (false);
f337($l1);
} while (false);
$t134 = $l1 + 548; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l6 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l1 + 304; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = $l1 + 308; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
f746(($l2 + 40) & 0xFFFFFFFF, $l6, unpack('V', $__astroPHP_M, $t135)[1], unpack('V', $__astroPHP_M, $t136)[1]);
do {
do {
$t137 = $l2 + 40; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l3 = unpack('V', $__astroPHP_M, $t137)[1];
$t138 = ($l3 === 0);
if ($t138) { break 1; }
$t139 = $l2 + 44; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
f396(($l2 + 32) & 0xFFFFFFFF, $l3, unpack('V', $__astroPHP_M, $t139)[1], 1065278, 8);
$t140 = $l2 + 32; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$t141 = (unpack('V', $__astroPHP_M, $t140)[1]) & 1;
if ($t141) { break 2; }
} while (false);
$t142 = f755($l1, $l5, 1);
$l4 = $t142;
break 3;
} while (false);
$t143 = $l1 + 48; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$t144 = $l2 + 36; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l3 = ((unpack('V', $__astroPHP_M, $t144)[1]) + $l6) & 0xFFFFFFFF;
$t145 = $l1 + 56; $t146 = ((unpack('V', $__astroPHP_M, $t143)[1]) + $l3) & 0xFFFFFFFF; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
f747(($l2 + 256) & 0xFFFFFFFF, $l1);
$t147 = $l2 + 256; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
$l11 = unpack('P', $__astroPHP_M, $t147)[1];
$t148 = $l2 + 264; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$t149 = $l1 + 296; $t150 = unpack('P', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
$t151 = $l1 + 288; $t152 = $l11; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
__st64($__astroPHP_M, $t151, $t152);
$t153 = $l1 + 304; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$t154 = $l1 + 308; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
f522(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t153)[1], unpack('V', $__astroPHP_M, $t154)[1], $l3, 1065288);
$t155 = $l2 + 24; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$t156 = $l2 + 28; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
f397(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t155)[1], unpack('V', $__astroPHP_M, $t156)[1]);
$t157 = $l1 + 48; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$t158 = $l2 + 20; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = $l2 + 16; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l7 = ((unpack('V', $__astroPHP_M, $t159)[1]) & 1) ? (((($l3 + (unpack('V', $__astroPHP_M, $t158)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF) : $l3;
$t160 = $l1 + 56; $t161 = ((unpack('V', $__astroPHP_M, $t157)[1]) + $l7) & 0xFFFFFFFF; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
f747(($l2 + 256) & 0xFFFFFFFF, $l1);
$t162 = $l2 + 256; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
$l11 = unpack('P', $__astroPHP_M, $t162)[1];
$t163 = $l2 + 264; if ($t163 < 0 || $t163 + 8 > $__astroPHP_N) __oob($t163);
$t164 = $l1 + 296; $t165 = unpack('P', $__astroPHP_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroPHP_N) __oob($t164);
__st64($__astroPHP_M, $t164, $t165);
$t166 = $l1 + 288; $t167 = $l11; if ($t166 < 0 || $t166 + 8 > $__astroPHP_N) __oob($t166);
__st64($__astroPHP_M, $t166, $t167);
do {
$t168 = $l4;
if ($t168) { break 1; }
$t169 = $l2 + 340; $t170 = 4294967295; if ($t169 < 0 || $t169 + 8 > $__astroPHP_N) __oob($t169);
__st64($__astroPHP_M, $t169, $t170);
$t171 = $l2 + 332; $t172 = 0; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l2 + 324; $t174 = 4; if ($t173 < 0 || $t173 + 8 > $__astroPHP_N) __oob($t173);
__st64($__astroPHP_M, $t173, $t174);
$t175 = $l2 + 316; $t176 = 0; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l2 + 308; $t178 = 4; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
__st64($__astroPHP_M, $t177, $t178);
$t179 = $l2 + 296; $t180 = 0; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l2 + 280; $t182 = 0; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l2 + 272; $t184 = 4; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
__st64($__astroPHP_M, $t183, $t184);
$t185 = $l2 + 264; $t186 = 1; if ($t185 < 0 || $t185 + 8 > $__astroPHP_N) __oob($t185);
__st64($__astroPHP_M, $t185, $t186);
$t187 = $l2 + 260; $t188 = $l3; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l2 + 256; $t190 = $l6; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255); $__astroPHP_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroPHP_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroPHP_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$t191 = $l1 + 540; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$t192 = $l2 + 348; $t193 = unpack('V', $__astroPHP_M, $t191)[1]; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255); $__astroPHP_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroPHP_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroPHP_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l1 + 544; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$l4 = unpack('V', $__astroPHP_M, $t194)[1];
$t195 = $l2 + 336; $t196 = $l4; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$__astroPHP_M[$t195] = chr($t196 & 255); $__astroPHP_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroPHP_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroPHP_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l2 + 320; $t198 = $l4; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255); $__astroPHP_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroPHP_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroPHP_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = $l2 + 284; $t200 = $l4; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = f754($l4, $l5, $l7, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t201;
$t202 = $l2 + 364; $t203 = -4294967290; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
__st64($__astroPHP_M, $t202, $t203);
$t204 = $l2 + 360; $t205 = 1065272; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$__astroPHP_M[$t204] = chr($t205 & 255); $__astroPHP_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroPHP_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroPHP_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l2 + 356; $t207 = ($l5 + 7) & 0xFFFFFFFF; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l2 + 352; $t209 = ($l5 + 1) & 0xFFFFFFFF; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255); $__astroPHP_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroPHP_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroPHP_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = f425($l1, ($l2 + 352) & 0xFFFFFFFF);
$l8 = $t210;
$t211 = $l1 + 544; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l9 = unpack('V', $__astroPHP_M, $t211)[1];
$t212 = $l2 + 248; if ($t212 < 0 || $t212 + 8 > $__astroPHP_N) __oob($t212);
$t213 = $l2 + 384; $t214 = unpack('P', $__astroPHP_M, $t212)[1]; if ($t213 < 0 || $t213 + 8 > $__astroPHP_N) __oob($t213);
__st64($__astroPHP_M, $t213, $t214);
$t215 = $l2 + 240; if ($t215 < 0 || $t215 + 8 > $__astroPHP_N) __oob($t215);
$t216 = $l2 + 376; $t217 = unpack('P', $__astroPHP_M, $t215)[1]; if ($t216 < 0 || $t216 + 8 > $__astroPHP_N) __oob($t216);
__st64($__astroPHP_M, $t216, $t217);
$t218 = f411($l9, $l5, $l6, 0, $l8, 0, ($l2 + 376) & 0xFFFFFFFF);
$l6 = $t218;
$t219 = $l2 + 388; $t220 = -4294967290; if ($t219 < 0 || $t219 + 8 > $__astroPHP_N) __oob($t219);
__st64($__astroPHP_M, $t219, $t220);
$t221 = $l2 + 384; $t222 = 1065272; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$__astroPHP_M[$t221] = chr($t222 & 255); $__astroPHP_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroPHP_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroPHP_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l2 + 380; $t224 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255); $__astroPHP_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroPHP_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroPHP_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l2 + 376; $t226 = ($l3 + 2) & 0xFFFFFFFF; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
$t227 = f425($l1, ($l2 + 376) & 0xFFFFFFFF);
$l8 = $t227;
$t228 = $l1 + 544; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$t229 = f756(unpack('V', $__astroPHP_M, $t228)[1], $l3, $l7, 0, $l8);
$l3 = $t229;
$t230 = $l1 + 544; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$l1 = unpack('V', $__astroPHP_M, $t230)[1];
f417(($l2 + 400) & 0xFFFFFFFF, $l1, 5, $l4);
$t231 = f405($l1, $l5, $l7, $l6, ($l2 + 400) & 0xFFFFFFFF, $l3);
$l4 = $t231;
break 3;
} while (false);
$t232 = $l2 + 388; $t233 = -4294967290; if ($t232 < 0 || $t232 + 8 > $__astroPHP_N) __oob($t232);
__st64($__astroPHP_M, $t232, $t233);
$t234 = $l2 + 384; $t235 = 1065272; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255); $__astroPHP_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroPHP_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroPHP_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l2 + 380; $t237 = ($l5 + 7) & 0xFFFFFFFF; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255); $__astroPHP_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroPHP_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroPHP_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l2 + 376; $t239 = ($l5 + 1) & 0xFFFFFFFF; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = f425($l1, ($l2 + 376) & 0xFFFFFFFF);
$l4 = $t240;
$t241 = $l1 + 544; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$l8 = unpack('V', $__astroPHP_M, $t241)[1];
$t242 = $l2 + 248; if ($t242 < 0 || $t242 + 8 > $__astroPHP_N) __oob($t242);
$t243 = $l2 + 264; $t244 = unpack('P', $__astroPHP_M, $t242)[1]; if ($t243 < 0 || $t243 + 8 > $__astroPHP_N) __oob($t243);
__st64($__astroPHP_M, $t243, $t244);
$t245 = $l2 + 240; if ($t245 < 0 || $t245 + 8 > $__astroPHP_N) __oob($t245);
$t246 = $l2 + 256; $t247 = unpack('P', $__astroPHP_M, $t245)[1]; if ($t246 < 0 || $t246 + 8 > $__astroPHP_N) __oob($t246);
__st64($__astroPHP_M, $t246, $t247);
$t248 = f411($l8, $l5, $l6, 0, $l4, 0, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t248;
$t249 = $l2 + 268; $t250 = -4294967290; if ($t249 < 0 || $t249 + 8 > $__astroPHP_N) __oob($t249);
__st64($__astroPHP_M, $t249, $t250);
$t251 = $l2 + 264; $t252 = 1065272; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$__astroPHP_M[$t251] = chr($t252 & 255); $__astroPHP_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroPHP_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroPHP_M[$t251 + 3] = chr(($t252 >> 24) & 255);
$t253 = $l2 + 260; $t254 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
$__astroPHP_M[$t253] = chr($t254 & 255); $__astroPHP_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroPHP_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroPHP_M[$t253 + 3] = chr(($t254 >> 24) & 255);
$t255 = $l2 + 256; $t256 = ($l3 + 2) & 0xFFFFFFFF; if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$__astroPHP_M[$t255] = chr($t256 & 255); $__astroPHP_M[$t255 + 1] = chr(($t256 >> 8) & 255); $__astroPHP_M[$t255 + 2] = chr(($t256 >> 16) & 255); $__astroPHP_M[$t255 + 3] = chr(($t256 >> 24) & 255);
$t257 = f425($l1, ($l2 + 256) & 0xFFFFFFFF);
$l8 = $t257;
$t258 = $l1 + 544; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$t259 = f756(unpack('V', $__astroPHP_M, $t258)[1], $l3, $l7, 0, $l8);
$l8 = $t259;
$t260 = $l1 + 304; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$t261 = $l1 + 308; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
f757(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t260)[1], unpack('V', $__astroPHP_M, $t261)[1], $l6, $l3, 1065304);
$t262 = $l1 + 544; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$t263 = $l2 + 8; if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$l9 = unpack('V', $__astroPHP_M, $t263)[1];
$t264 = $l2 + 12; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$l10 = unpack('V', $__astroPHP_M, $t264)[1];
$t265 = f404(unpack('V', $__astroPHP_M, $t262)[1], $l6, $l3, $l9, $l10, $l9, $l10);
$l3 = $t265;
$t266 = $l1 + 544; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$l1 = unpack('V', $__astroPHP_M, $t266)[1];
f417(($l2 + 352) & 0xFFFFFFFF, $l1, 0, $l3);
$t267 = f405($l1, $l5, $l7, $l4, ($l2 + 352) & 0xFFFFFFFF, $l8);
$l4 = $t267;
break 2;
} while (false);
$t268 = $l2 + 268; $t269 = -4294967290; if ($t268 < 0 || $t268 + 8 > $__astroPHP_N) __oob($t268);
__st64($__astroPHP_M, $t268, $t269);
$t270 = $l2 + 264; $t271 = 1065272; if ($t270 < 0 || $t270 + 4 > $__astroPHP_N) __oob($t270);
$__astroPHP_M[$t270] = chr($t271 & 255); $__astroPHP_M[$t270 + 1] = chr(($t271 >> 8) & 255); $__astroPHP_M[$t270 + 2] = chr(($t271 >> 16) & 255); $__astroPHP_M[$t270 + 3] = chr(($t271 >> 24) & 255);
$t272 = $l2 + 260; $t273 = ($l5 + 7) & 0xFFFFFFFF; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$__astroPHP_M[$t272] = chr($t273 & 255); $__astroPHP_M[$t272 + 1] = chr(($t273 >> 8) & 255); $__astroPHP_M[$t272 + 2] = chr(($t273 >> 16) & 255); $__astroPHP_M[$t272 + 3] = chr(($t273 >> 24) & 255);
$t274 = $l2 + 256; $t275 = ($l5 + 1) & 0xFFFFFFFF; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$__astroPHP_M[$t274] = chr($t275 & 255); $__astroPHP_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroPHP_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroPHP_M[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = f425($l1, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t276;
$t277 = $l1 + 544; if ($t277 < 0 || $t277 + 4 > $__astroPHP_N) __oob($t277);
$l6 = unpack('V', $__astroPHP_M, $t277)[1];
$t278 = $l2 + 248; if ($t278 < 0 || $t278 + 8 > $__astroPHP_N) __oob($t278);
$t279 = $l2 + 384; $t280 = unpack('P', $__astroPHP_M, $t278)[1]; if ($t279 < 0 || $t279 + 8 > $__astroPHP_N) __oob($t279);
__st64($__astroPHP_M, $t279, $t280);
$t281 = $l2 + 240; if ($t281 < 0 || $t281 + 8 > $__astroPHP_N) __oob($t281);
$t282 = $l2 + 376; $t283 = unpack('P', $__astroPHP_M, $t281)[1]; if ($t282 < 0 || $t282 + 8 > $__astroPHP_N) __oob($t282);
__st64($__astroPHP_M, $t282, $t283);
$t284 = f411($l6, $l5, $l3, 0, $l4, 0, ($l2 + 376) & 0xFFFFFFFF);
$l4 = $t284;
$t285 = $l1 + 544; if ($t285 < 0 || $t285 + 4 > $__astroPHP_N) __oob($t285);
$l1 = unpack('V', $__astroPHP_M, $t285)[1];
$t286 = $l2 + 388; $t287 = $l1; if ($t286 < 0 || $t286 + 4 > $__astroPHP_N) __oob($t286);
$__astroPHP_M[$t286] = chr($t287 & 255); $__astroPHP_M[$t286 + 1] = chr(($t287 >> 8) & 255); $__astroPHP_M[$t286 + 2] = chr(($t287 >> 16) & 255); $__astroPHP_M[$t286 + 3] = chr(($t287 >> 24) & 255);
$t288 = $l2 + 384; $t289 = 0; if ($t288 < 0 || $t288 + 4 > $__astroPHP_N) __oob($t288);
$__astroPHP_M[$t288] = chr($t289 & 255); $__astroPHP_M[$t288 + 1] = chr(($t289 >> 8) & 255); $__astroPHP_M[$t288 + 2] = chr(($t289 >> 16) & 255); $__astroPHP_M[$t288 + 3] = chr(($t289 >> 24) & 255);
$t290 = $l2 + 376; $t291 = 4; if ($t290 < 0 || $t290 + 8 > $__astroPHP_N) __oob($t290);
__st64($__astroPHP_M, $t290, $t291);
$t292 = f405($l1, $l5, $l3, $l4, ($l2 + 376) & 0xFFFFFFFF, 0);
$l4 = $t292;
} while (false);
$l3 = 1;
break 4;
} while (false);
$l3 = 1;
$t293 = f755($l1, $l5, 1);
$l4 = $t293;
break 3;
} while (false);
$t294 = $l2 + 132; if ($t294 < 0 || $t294 + 4 > $__astroPHP_N) __oob($t294);
$l9 = unpack('V', $__astroPHP_M, $t294)[1];
f757(($l2 + 120) & 0xFFFFFFFF, $l3, $l7, 1, $l9, 1065336);
$t295 = $l2 + 120; if ($t295 < 0 || $t295 + 4 > $__astroPHP_N) __oob($t295);
$l4 = unpack('V', $__astroPHP_M, $t295)[1];
$t296 = $l2 + 124; if ($t296 < 0 || $t296 + 4 > $__astroPHP_N) __oob($t296);
$l7 = unpack('V', $__astroPHP_M, $t296)[1];
f2612(($l2 + 112) & 0xFFFFFFFF, $l4, $l7, 1065352, 7);
do {
do {
$t297 = $l2 + 112; if ($t297 < 0 || $t297 + 4 > $__astroPHP_N) __oob($t297);
$l3 = unpack('V', $__astroPHP_M, $t297)[1];
$t298 = ($l3 === 0);
if ($t298) { break 1; }
$t299 = $l2 + 116; if ($t299 < 0 || $t299 + 4 > $__astroPHP_N) __oob($t299);
$l8 = unpack('V', $__astroPHP_M, $t299)[1];
break 2;
} while (false);
f2612(($l2 + 104) & 0xFFFFFFFF, $l4, $l7, 1064752, 7);
$t300 = $l2 + 108; if ($t300 < 0 || $t300 + 4 > $__astroPHP_N) __oob($t300);
$l8 = unpack('V', $__astroPHP_M, $t300)[1];
$t301 = $l2 + 104; if ($t301 < 0 || $t301 + 4 > $__astroPHP_N) __oob($t301);
$l3 = unpack('V', $__astroPHP_M, $t301)[1];
} while (false);
do {
$t302 = $l3;
if ($t302) { break 1; }
f2612(($l2 + 96) & 0xFFFFFFFF, $l4, $l7, 1064759, 7);
$t303 = $l2 + 100; if ($t303 < 0 || $t303 + 4 > $__astroPHP_N) __oob($t303);
$l8 = unpack('V', $__astroPHP_M, $t303)[1];
$t304 = $l2 + 96; if ($t304 < 0 || $t304 + 4 > $__astroPHP_N) __oob($t304);
$l3 = unpack('V', $__astroPHP_M, $t304)[1];
} while (false);
f2817(($l2 + 88) & 0xFFFFFFFF, $l4, $l7);
do {
do {
$t305 = $l3;
if ($t305) { break 1; }
$t306 = $l2 + 92; if ($t306 < 0 || $t306 + 4 > $__astroPHP_N) __oob($t306);
$l7 = unpack('V', $__astroPHP_M, $t306)[1];
$t307 = $l2 + 88; if ($t307 < 0 || $t307 + 4 > $__astroPHP_N) __oob($t307);
$l8 = unpack('V', $__astroPHP_M, $t307)[1];
break 2;
} while (false);
f2817(($l2 + 80) & 0xFFFFFFFF, $l3, $l8);
$t308 = $l2 + 84; if ($t308 < 0 || $t308 + 4 > $__astroPHP_N) __oob($t308);
$l7 = unpack('V', $__astroPHP_M, $t308)[1];
$t309 = $l2 + 80; if ($t309 < 0 || $t309 + 4 > $__astroPHP_N) __oob($t309);
$l8 = unpack('V', $__astroPHP_M, $t309)[1];
} while (false);
do {
do {
do {
$t310 = $l1 + 544; if ($t310 < 0 || $t310 + 4 > $__astroPHP_N) __oob($t310);
$l10 = unpack('V', $__astroPHP_M, $t310)[1];
$t311 = $l10 + 8; if ($t311 < 0 || $t311 + 4 > $__astroPHP_N) __oob($t311);
$l3 = unpack('V', $__astroPHP_M, $t311)[1];
$t312 = $l3 + 16; if ($t312 < 0 || $t312 + 4 > $__astroPHP_N) __oob($t312);
$l4 = unpack('V', $__astroPHP_M, $t312)[1];
$t313 = ($l4 < 16);
if ($t313) { break 1; }
$l4 = (($l4 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t314 = $l3; if ($t314 < 0 || $t314 + 4 > $__astroPHP_N) __oob($t314);
$t315 = ($l4 < (unpack('V', $__astroPHP_M, $t314)[1]));
if ($t315) { break 1; }
$t316 = $l3 + 16; $t317 = $l4; if ($t316 < 0 || $t316 + 4 > $__astroPHP_N) __oob($t316);
$__astroPHP_M[$t316] = chr($t317 & 255); $__astroPHP_M[$t316 + 1] = chr(($t317 >> 8) & 255); $__astroPHP_M[$t316 + 2] = chr(($t317 >> 16) & 255); $__astroPHP_M[$t316 + 3] = chr(($t317 >> 24) & 255);
break 2;
} while (false);
$t318 = f2853($l10, 4, 16);
$l4 = $t318;
$t319 = ($l4 === 0);
if ($t319) { break 2; }
} while (false);
$t320 = $l4 + 12; $t321 = $l7; if ($t320 < 0 || $t320 + 4 > $__astroPHP_N) __oob($t320);
$__astroPHP_M[$t320] = chr($t321 & 255); $__astroPHP_M[$t320 + 1] = chr(($t321 >> 8) & 255); $__astroPHP_M[$t320 + 2] = chr(($t321 >> 16) & 255); $__astroPHP_M[$t320 + 3] = chr(($t321 >> 24) & 255);
$t322 = $l4 + 8; $t323 = $l8; if ($t322 < 0 || $t322 + 4 > $__astroPHP_N) __oob($t322);
$__astroPHP_M[$t322] = chr($t323 & 255); $__astroPHP_M[$t322 + 1] = chr(($t323 >> 8) & 255); $__astroPHP_M[$t322 + 2] = chr(($t323 >> 16) & 255); $__astroPHP_M[$t322 + 3] = chr(($t323 >> 24) & 255);
$l3 = ((($l6 + $l9) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t324 = $l4 + 4; $t325 = $l3; if ($t324 < 0 || $t324 + 4 > $__astroPHP_N) __oob($t324);
$__astroPHP_M[$t324] = chr($t325 & 255); $__astroPHP_M[$t324 + 1] = chr(($t325 >> 8) & 255); $__astroPHP_M[$t324 + 2] = chr(($t325 >> 16) & 255); $__astroPHP_M[$t324 + 3] = chr(($t325 >> 24) & 255);
$t326 = $l4; $t327 = $l5; if ($t326 < 0 || $t326 + 4 > $__astroPHP_N) __oob($t326);
$__astroPHP_M[$t326] = chr($t327 & 255); $__astroPHP_M[$t326 + 1] = chr(($t327 >> 8) & 255); $__astroPHP_M[$t326 + 2] = chr(($t327 >> 16) & 255); $__astroPHP_M[$t326 + 3] = chr(($t327 >> 24) & 255);
$t328 = $l1 + 48; if ($t328 < 0 || $t328 + 4 > $__astroPHP_N) __oob($t328);
$t329 = $l1 + 56; $t330 = ((unpack('V', $__astroPHP_M, $t328)[1]) + $l3) & 0xFFFFFFFF; if ($t329 < 0 || $t329 + 4 > $__astroPHP_N) __oob($t329);
$__astroPHP_M[$t329] = chr($t330 & 255); $__astroPHP_M[$t329 + 1] = chr(($t330 >> 8) & 255); $__astroPHP_M[$t329 + 2] = chr(($t330 >> 16) & 255); $__astroPHP_M[$t329 + 3] = chr(($t330 >> 24) & 255);
f747(($l2 + 256) & 0xFFFFFFFF, $l1);
$t331 = $l2 + 264; if ($t331 < 0 || $t331 + 8 > $__astroPHP_N) __oob($t331);
$l11 = unpack('P', $__astroPHP_M, $t331)[1];
$t332 = $l2 + 256; if ($t332 < 0 || $t332 + 8 > $__astroPHP_N) __oob($t332);
$l12 = unpack('P', $__astroPHP_M, $t332)[1];
$l3 = 6;
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t333 = $l1 + 288; $t334 = $l12; if ($t333 < 0 || $t333 + 8 > $__astroPHP_N) __oob($t333);
__st64($__astroPHP_M, $t333, $t334);
$t335 = $l1 + 296; $t336 = $l11; if ($t335 < 0 || $t335 + 8 > $__astroPHP_N) __oob($t335);
__st64($__astroPHP_M, $t335, $t336);
} while (false);
f376(($l2 + 160) & 0xFFFFFFFF);
} while (false);
$t337 = $l0 + 4; $t338 = $l4; if ($t337 < 0 || $t337 + 4 > $__astroPHP_N) __oob($t337);
$__astroPHP_M[$t337] = chr($t338 & 255); $__astroPHP_M[$t337 + 1] = chr(($t338 >> 8) & 255); $__astroPHP_M[$t337 + 2] = chr(($t338 >> 16) & 255); $__astroPHP_M[$t337 + 3] = chr(($t338 >> 24) & 255);
$t339 = $l0; $t340 = $l3; if ($t339 < 0 || $t339 + 1 > $__astroPHP_N) __oob($t339);
$__astroPHP_M[$t339] = chr($t340 & 255);
$__astroPHP_G0 = ($l2 + 416) & 0xFFFFFFFF;
return;
} while (false);
f2984($l4, $l7, 0, $l3, 1065320);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f745($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 304; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 288; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l6 = unpack('P', $__astroPHP_M, $t1)[1];
f775(($l1 + 8) & 0xFFFFFFFF, $l0);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
f782($l0);
$t4 = $l0 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = ($l6 & 0xFFFFFFFF);
$l5 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$t5 = f404(unpack('V', $__astroPHP_M, $t4)[1], $l0, $l5, $l4, $l3, ($l2 + $l0) & 0xFFFFFFFF, ($l5 - $l0) & 0xFFFFFFFF);
$l0 = $t5;
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f746($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
do {
do {
$t1 = ($l3 > $l1);
if ($t1) { break 1; }
$t2 = ($l3 !== $l1);
if ($t2) { break 2; }
break 3;
} while (false);
$t3 = (($l2 + $l1) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (__s32((__s8_32(ord($__astroPHP_M[$t3])))) > __s32(4294967231));
if ($t4) { break 2; }
} while (false);
$l2 = 0;
break 2;
} while (false);
$l2 = ($l2 + $l1) & 0xFFFFFFFF;
$l1 = ($l3 - $l1) & 0xFFFFFFFF;
} while (false);
$t5 = $l0 + 4; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f747($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 48; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1 + 64; $t3 = ((unpack('V', $__astroPHP_M, $t0)[1]) - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = f1257($l1);
f763($l0, $l1, $t4);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f748($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f634(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return ($l0 & 1) ? $l2 : 4294967295;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f749($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
do {
do {
do {
do {
do {
do {
do {
$t1 = $l2;
if ($t1) { break 1; }
$t2 = (($l4 & 255) === 132);
if ($t2) { break 2; }
f830(($l3 + 8) & 0xFFFFFFFF, $l0);
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = $l3 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f1367(($l3 + 32) & 0xFFFFFFFF, ord($__astroPHP_M[$t3]), unpack('V', $__astroPHP_M, $t4)[1]);
f283($l0, 132);
break 6;
} while (false);
$l2 = $l4 & 255;
$t5 = ($l2 === 107);
if ($t5) { break 2; }
$t6 = ($l2 === 132);
if ($t6) { break 3; }
f830($l3, $l0);
$t7 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
f1367(($l3 + 32) & 0xFFFFFFFF, ord($__astroPHP_M[$t7]), unpack('V', $__astroPHP_M, $t8)[1]);
f780($l0, 132);
break 5;
} while (false);
f283($l0, 132);
break 3;
} while (false);
f1401(($l3 + 16) & 0xFFFFFFFF, $l0, $l1);
$t9 = $l0 + 544; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 548; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = f821(unpack('V', $__astroPHP_M, $t9)[1], $l1, unpack('V', $__astroPHP_M, $t10)[1], ($l3 + 16) & 0xFFFFFFFF);
$l0 = $t11;
break 4;
} while (false);
f780($l0, 132);
} while (false);
$t12 = $l3 + 32; $t13 = 64; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
$t14 = $l3 + 36; $t15 = ($l1 + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 44; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 548; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 40; $t20 = ((unpack('V', $__astroPHP_M, $t18)[1]) + 4294967295) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$t21 = $l0 + 544; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 548; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = f821(unpack('V', $__astroPHP_M, $t21)[1], $l1, unpack('V', $__astroPHP_M, $t22)[1], ($l3 + 32) & 0xFFFFFFFF);
$l0 = $t23;
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f750($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f830(($l2 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
f780($l0, 132);
$t2 = $l0 + 548; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
$t3 = $l0 + 544; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l6 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l7 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l0 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l0 < 20);
if ($t6) { break 1; }
$l0 = (($l0 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t7 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l0 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l7 + 16; $t10 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l6, 4, 20);
$l0 = $t11;
$t12 = $l0;
if ($t12) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l0 + 16; $t14 = 4294967295; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; $t16 = $l4; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l0 + 4; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 12; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f751($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f780($l0, 130);
$t0 = $l3 + 16; $t1 = 4294967295; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 548; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l3 + 12; $t6 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
f1389(($l3 + 20) & 0xFFFFFFFF, $l0, $l2);
$t7 = $l3 + 40; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
do {
do {
$t8 = $l3 + 36; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l3 + 44; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l3 + 56; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
break 2;
} while (false);
f2577($l3, ($l2 + 8) & 0xFFFFFFFF);
$t13 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l3 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = f1351($l1, $l4, unpack('V', $__astroPHP_M, $t13)[1], unpack('V', $__astroPHP_M, $t14)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t15);
$t16 = $l3 + 60; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 56; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l2 = unpack('V', $__astroPHP_M, $t21)[1];
} while (false);
$t22 = $l3 + 52; $t23 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 544; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 548; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = f812(unpack('V', $__astroPHP_M, $t24)[1], $l1, unpack('V', $__astroPHP_M, $t25)[1], ($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$l0 = $t26;
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f752($l0, $l1) {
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
$t0 = $l2 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 12; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l3 = ($l1 + 152) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l4 = ord($__astroPHP_M[$t7]);
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$t9 = ($l4 === 107);
if ($t9) { break 1; }
$t10 = ($l4 === 130);
if ($t10) { break 1; }
$t11 = ($l4 === 141);
if ($t11) { break 1; }
$t12 = $l1 + 312; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = unpack('V', $__astroPHP_M, $t12)[1];
if ($t13) { break 1; }
do {
do {
$t14 = ($l4 === 1);
if ($t14) { break 1; }
$t15 = ($l4 === 109);
if ($t15) { break 2; }
$t16 = ($l4 !== 160);
if ($t16) { break 6; }
} while (false);
$t17 = f724($l3);
$t18 = $l2 + 16; $t19 = $t17; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
f542(($l2 + 16) & 0xFFFFFFFF);
break 5;
} while (false);
f764(($l2 + 16) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 24; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = ((ord($__astroPHP_M[$t20])) === 132);
if ($t21) { break 2; }
f764(($l2 + 16) & 0xFFFFFFFF, $l1);
$t22 = $l2 + 24; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) === 102);
if ($t23) { break 3; }
do {
$t24 = f1396($l1);
$l4 = $t24;
$t25 = ($l4 === 0);
if ($t25) { break 1; }
f286($l2, 0, $l4);
continue 7;
} while (false);
$l4 = 0;
$t26 = f1397($l1);
$l5 = $t26;
break 5;
} while (false);
$t27 = $l2 + 8; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l2; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
f337($l1);
f337($l1);
continue 4;
} while (false);
$l4 = 1;
$t33 = f1358($l1);
$l5 = $t33;
break 2;
} while (false);
$l4 = 0;
$t34 = f1386($l1);
$l5 = $t34;
} while (false);
f286($l2, $l4, $l5);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f753($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2) { break 1; }
$t3 = (($l0 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 1);
if ($t5) { break 1; }
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l3 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = f586(unpack('V', $__astroPHP_M, $t7)[1], unpack('V', $__astroPHP_M, $t8)[1], 1065980, 4);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l0 = 1;
$t11 = $l2 + 16; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ord($__astroPHP_M[$t11]);
if ($t12) { break 4; }
$t13 = $l2 + 20; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l0 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l1 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l2 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = f586($l1, $l2, 1067852, 15);
$t17 = $t16;
if ($t17) { break 3; }
$t18 = f586($l1, $l2, 1067867, 15);
$t19 = $t18;
if ($t19) { break 3; }
$t20 = f586($l1, $l2, 1067882, 22);
$t21 = $t20;
if ($t21) { break 3; }
$t22 = f586($l1, $l2, 1067904, 22);
$t23 = $t22;
if ($t23) { break 3; }
$l0 = 0;
$t24 = f586($l1, $l2, 1067926, 24);
$t25 = $t24;
if ($t25) { break 4; }
$t26 = f586($l1, $l2, 1066402, 6);
$s0 = $t26 ^ 1;
return $s0;
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f754($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l5 < 104);
if ($t2) { break 1; }
$l5 = (($l5 + 4294967192) & 0xFFFFFFFF) & 4294967292;
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l5 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 104);
$l5 = $t7;
$t8 = $l5;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l5 + 4; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
__copy($__astroPHP_M, ($l5 + 8) & 0xFFFFFFFF, $l3, 96);
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

