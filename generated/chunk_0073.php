<?php
namespace AstroValidation;
function f2685($l0, $l1) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l2 = ($__hbG0 - 128) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 20; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 76; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 68; $t5 = 17179869184; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = 0 + 1106080; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l2 + 88; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = 0 + 1106072; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l2 + 80; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = f2629(4);
$l5 = $t12;
$t13 = $l5; $t14 = 0; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 40; $t16 = 1; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l2 + 36; $t18 = $l5; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 32; $t20 = 1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$l6 = ($l1 + 28) & 0xFFFFFFFF;
$l7 = 0;
$l5 = 0;
$l8 = 0;
while (true) {
$l9 = $l7;
$l10 = $l9 ^ 4294967295;
do {
do {
do {
do {
do {
do {
do {
while (true) {
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
$t21 = $l2 + 24; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ((unpack('V', $__hbM, $t21)[1]) !== 1);
if ($t22) { break 4; }
do {
$t23 = (($l5 & 1) === 0);
if ($t23) { break 1; }
$l5 = 0;
break 8;
} while (false);
$l5 = 0;
$l7 = 0;
do {
$t24 = $l2 + 28; if ($t24 + 4 > $__hbN) __oob($t24);
$l11 = unpack('V', $__hbM, $t24)[1];
$t25 = ($l11 + 4294967205) & 0xFFFFFFFF;
if ($t25 === 0) { break 4; } elseif ($t25 === 1) { break 3; } elseif ($t25 === 2) { break 9; } else { break 1; }
} while (false);
do {
do {
do {
$t26 = $l10 & ((int)(($l11 === 124)));
if ($t26) { break 1; }
$t27 = ((($l9 | ((int)(($l11 !== 41)))) & 1) === 0);
if ($t27) { break 2; }
$t28 = ((($l9 | ((int)(($l11 !== 40)))) & 1) === 0);
if ($t28) { break 3; }
break 10;
} while (false);
$t29 = $l2 + 44; if ($t29 + 4 > $__hbN) __oob($t29);
$l11 = unpack('V', $__hbM, $t29)[1];
$t30 = $l2 + 40; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = ($l11 >= (unpack('V', $__hbM, $t30)[1]));
if ($t31) { break 8; }
$t32 = $l2 + 36; if ($t32 + 4 > $__hbN) __oob($t32);
$l11 = ((unpack('V', $__hbM, $t32)[1]) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t33 = $l11; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l11; $t35 = ((unpack('V', $__hbM, $t33)[1]) + 1) & 0xFFFFFFFF; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
break 8;
} while (false);
do {
$t36 = $l2 + 44; if ($t36 + 4 > $__hbN) __oob($t36);
$l5 = unpack('V', $__hbM, $t36)[1];
$t37 = $l2 + 40; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = ($l5 >= (unpack('V', $__hbM, $t37)[1]));
if ($t38) { break 1; }
$t39 = $l2 + 36; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = (((unpack('V', $__hbM, $t39)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t41 = 0; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
} while (false);
$l7 = 0;
$t42 = $l2 + 44; $t43 = ($l5 - ((int)(($l5 !== 0)))) & 0xFFFFFFFF; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$l5 = 0;
break 9;
} while (false);
f2687($l1);
$t44 = $l2 + 44; if ($t44 + 4 > $__hbN) __oob($t44);
$l7 = ((unpack('V', $__hbM, $t44)[1]) + 1) & 0xFFFFFFFF;
$t45 = $l2 + 44; $t46 = $l7; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 40; if ($t47 + 4 > $__hbN) __oob($t47);
$l5 = unpack('V', $__hbM, $t47)[1];
$l11 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
$t48 = ($l5 > $l7);
if ($t48) { break 2; }
do {
$t49 = $l2 + 32; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = ($l5 !== (unpack('V', $__hbM, $t49)[1]));
if ($t50) { break 1; }
f1328(($l2 + 32) & 0xFFFFFFFF);
} while (false);
$t51 = $l2 + 36; if ($t51 + 4 > $__hbN) __oob($t51);
$t52 = (((unpack('V', $__hbM, $t51)[1]) + $l11) & 0xFFFFFFFF); $t53 = 0; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t54 = $l2 + 40; $t55 = $l5; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$t56 = $l2 + 44; if ($t56 + 4 > $__hbN) __oob($t56);
$l7 = unpack('V', $__hbM, $t56)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
$t57 = f2694($l1, 63, 58);
$t58 = $t57;
if ($t58) { continue 1; }
$t59 = f2694($l1, 63, 61);
$t60 = $t59;
if ($t60) { continue 1; }
$t61 = f2694($l1, 63, 33);
$t62 = $t61;
if ($t62) { continue 1; }
$t63 = f2695($l1, 63, 60, 61);
$t64 = $t63;
if ($t64) { continue 1; }
$t65 = f2695($l1, 63, 60, 33);
$t66 = $t65;
if ($t66) { continue 1; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t67 = f2694($l1, 63, 60);
$t68 = ($t67 === 0);
if ($t68) { continue 1; }
$t69 = $l1 + 24; if ($t69 + 4 > $__hbN) __oob($t69);
$l12 = unpack('V', $__hbM, $t69)[1];
do {
while (true) {
f2686(($l2 + 16) & 0xFFFFFFFF, $l1);
$t70 = $l2 + 16; if ($t70 + 4 > $__hbN) __oob($t70);
$t71 = ((unpack('V', $__hbM, $t70)[1]) !== 1);
if ($t71) { break 2; }
$t72 = $l2 + 20; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = ((unpack('V', $__hbM, $t72)[1]) === 62);
if ($t73) { break 2; }
f2687($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t74 = $l1 + 24; if ($t74 + 4 > $__hbN) __oob($t74);
$l13 = unpack('V', $__hbM, $t74)[1];
$t75 = f2674($l1, 62);
$t76 = ($t75 === 0);
if ($t76) { continue 1; }
f2688(($l2 + 8) & 0xFFFFFFFF, $l1, $l12, $l13);
$t77 = $l2 + 12; if ($t77 + 4 > $__hbN) __oob($t77);
$l14 = unpack('V', $__hbM, $t77)[1];
$t78 = $l2 + 100; $t79 = $l14; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l2 + 8; if ($t80 + 4 > $__hbN) __oob($t80);
$l15 = unpack('V', $__hbM, $t80)[1];
$t81 = $l2 + 96; $t82 = $l15; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l2 + 44; if ($t83 + 4 > $__hbN) __oob($t83);
$t84 = $l2 + 124; $t85 = ((unpack('V', $__hbM, $t83)[1]) + 1) & 0xFFFFFFFF; if ($t84 + 4 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255); $__hbM[$t84 + 1] = chr(($t85 >> 8) & 255); $__hbM[$t84 + 2] = chr(($t85 >> 16) & 255); $__hbM[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l2 + 36; if ($t86 + 4 > $__hbN) __oob($t86);
$l11 = unpack('V', $__hbM, $t86)[1];
$t87 = $l2 + 40; if ($t87 + 4 > $__hbN) __oob($t87);
$t88 = $l2 + 120; $t89 = ($l11 + (((unpack('V', $__hbM, $t87)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l2 + 116; $t91 = $l11; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
f2737(($l2 + 104) & 0xFFFFFFFF, ($l2 + 116) & 0xFFFFFFFF);
$t92 = $l2 + 72; if ($t92 + 4 > $__hbN) __oob($t92);
$l16 = unpack('V', $__hbM, $t92)[1];
$t93 = $l2 + 76; if ($t93 + 4 > $__hbN) __oob($t93);
$l17 = unpack('V', $__hbM, $t93)[1];
$l18 = __mul32($l17, 28);
$l19 = ($l16 + $l18) & 0xFFFFFFFF;
$t94 = $l2 + 112; if ($t94 + 4 > $__hbN) __oob($t94);
$l20 = unpack('V', $__hbM, $t94)[1];
$t95 = $l2 + 108; if ($t95 + 4 > $__hbN) __oob($t95);
$l21 = unpack('V', $__hbM, $t95)[1];
$l22 = $l16;
do {
do {
while (true) {
$l23 = $l22;
$t96 = ($l23 === $l19);
if ($t96) { break 2; }
$l22 = ($l23 + 28) & 0xFFFFFFFF;
$t97 = f2670(($l23 + 12) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
$t98 = ($t97 === 0);
if ($t98) { continue 1; }
$t99 = $l23 + 8; if ($t99 + 4 > $__hbN) __oob($t99);
$l11 = unpack('V', $__hbM, $t99)[1];
$l24 = (((($l11 < $l20)) ? $l11 : $l20) + 1) & 0xFFFFFFFF;
$t100 = $l23 + 4; if ($t100 + 4 > $__hbN) __oob($t100);
$l11 = unpack('V', $__hbM, $t100)[1];
$l7 = $l21;
while (true) {
$l24 = ($l24 + 4294967295) & 0xFFFFFFFF;
$t101 = ($l24 === 0);
if ($t101) { break 4; }
$t102 = $l7; if ($t102 + 4 > $__hbN) __oob($t102);
$l25 = unpack('V', $__hbM, $t102)[1];
$t103 = $l11; if ($t103 + 4 > $__hbN) __oob($t103);
$l26 = unpack('V', $__hbM, $t103)[1];
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$t104 = ($l26 !== $l25);
if ($t104) { continue 2; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t105 = $l2 + 68; if ($t105 + 4 > $__hbN) __oob($t105);
$t106 = ($l17 !== (unpack('V', $__hbM, $t105)[1]));
if ($t106) { break 1; }
f2738(($l2 + 68) & 0xFFFFFFFF);
$t107 = $l2 + 72; if ($t107 + 4 > $__hbN) __oob($t107);
$l16 = unpack('V', $__hbM, $t107)[1];
} while (false);
$l11 = ($l16 + $l18) & 0xFFFFFFFF;
$t108 = $l2 + 112; if ($t108 + 4 > $__hbN) __oob($t108);
$t109 = $l11 + 8; $t110 = unpack('V', $__hbM, $t108)[1]; if ($t109 + 4 > $__hbN) __oob($t109);
$__hbM[$t109] = chr($t110 & 255); $__hbM[$t109 + 1] = chr(($t110 >> 8) & 255); $__hbM[$t109 + 2] = chr(($t110 >> 16) & 255); $__hbM[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l2 + 104; if ($t111 + 8 > $__hbN) __oob($t111);
$t112 = $l11; $t113 = unpack('P', $__hbM, $t111)[1]; if ($t112 + 8 > $__hbN) __oob($t112);
__st64($__hbM, $t112, $t113);
$t114 = $l11 + 24; $t115 = $l13; if ($t114 + 4 > $__hbN) __oob($t114);
$__hbM[$t114] = chr($t115 & 255); $__hbM[$t114 + 1] = chr(($t115 >> 8) & 255); $__hbM[$t114 + 2] = chr(($t115 >> 16) & 255); $__hbM[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l11 + 20; $t117 = $l12; if ($t116 + 4 > $__hbN) __oob($t116);
$__hbM[$t116] = chr($t117 & 255); $__hbM[$t116 + 1] = chr(($t117 >> 8) & 255); $__hbM[$t116 + 2] = chr(($t117 >> 16) & 255); $__hbM[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l11 + 16; $t119 = $l14; if ($t118 + 4 > $__hbN) __oob($t118);
$__hbM[$t118] = chr($t119 & 255); $__hbM[$t118 + 1] = chr(($t119 >> 8) & 255); $__hbM[$t118 + 2] = chr(($t119 >> 16) & 255); $__hbM[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l11 + 12; $t121 = $l15; if ($t120 + 4 > $__hbN) __oob($t120);
$__hbM[$t120] = chr($t121 & 255); $__hbM[$t120 + 1] = chr(($t121 >> 8) & 255); $__hbM[$t120 + 2] = chr(($t121 >> 16) & 255); $__hbM[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l2 + 76; $t123 = ($l17 + 1) & 0xFFFFFFFF; if ($t122 + 4 > $__hbN) __oob($t122);
$__hbM[$t122] = chr($t123 & 255); $__hbM[$t122 + 1] = chr(($t123 >> 8) & 255); $__hbM[$t122 + 2] = chr(($t123 >> 16) & 255); $__hbM[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = f2739(($l2 + 80) & 0xFFFFFFFF, $l15, $l14);
continue 2;
} while (false);
break;
}
$t125 = f2629(16);
$l7 = $t125;
$t126 = $l23 + 20; if ($t126 + 8 > $__hbN) __oob($t126);
$l27 = unpack('P', $__hbM, $t126)[1];
$t127 = $l7 + 12; $t128 = $l13; if ($t127 + 4 > $__hbN) __oob($t127);
$__hbM[$t127] = chr($t128 & 255); $__hbM[$t127 + 1] = chr(($t128 >> 8) & 255); $__hbM[$t127 + 2] = chr(($t128 >> 16) & 255); $__hbM[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l7 + 8; $t130 = $l12; if ($t129 + 4 > $__hbN) __oob($t129);
$__hbM[$t129] = chr($t130 & 255); $__hbM[$t129 + 1] = chr(($t130 >> 8) & 255); $__hbM[$t129 + 2] = chr(($t130 >> 16) & 255); $__hbM[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l7; $t132 = $l27; if ($t131 + 8 > $__hbN) __oob($t131);
__st64($__hbM, $t131, $t132);
f1815(($l2 + 104) & 0xFFFFFFFF);
f1815(($l2 + 32) & 0xFFFFFFFF);
f2663(($l2 + 80) & 0xFFFFFFFF);
$l11 = 0;
$l5 = 2;
$l9 = 2;
break 4;
} while (false);
$l5 = 1;
break 5;
} while (false);
$l7 = 1;
break 5;
} while (false);
$t133 = $l2 + 92; if ($t133 + 4 > $__hbN) __oob($t133);
$l5 = unpack('V', $__hbM, $t133)[1];
$t134 = $l2 + 88; if ($t134 + 4 > $__hbN) __oob($t134);
$l7 = unpack('V', $__hbM, $t134)[1];
$t135 = $l2 + 84; if ($t135 + 4 > $__hbN) __oob($t135);
$l9 = unpack('V', $__hbM, $t135)[1];
$t136 = $l2 + 80; if ($t136 + 4 > $__hbN) __oob($t136);
$l11 = unpack('V', $__hbM, $t136)[1];
f1815(($l2 + 32) & 0xFFFFFFFF);
} while (false);
f2740(($l2 + 68) & 0xFFFFFFFF);
f2741(($l2 + 68) & 0xFFFFFFFF);
do {
do {
do {
do {
$t137 = ($l11 === 0);
if ($t137) { break 1; }
$t138 = $l1 + 44; $t139 = $l8; if ($t138 + 4 > $__hbN) __oob($t138);
$__hbM[$t138] = chr($t139 & 255); $__hbM[$t138 + 1] = chr(($t139 >> 8) & 255); $__hbM[$t138 + 2] = chr(($t139 >> 16) & 255); $__hbM[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l1 + 48; if ($t140 + 1 > $__hbN) __oob($t140);
$t141 = $l1 + 49; if ($t141 + 1 > $__hbN) __oob($t141);
$t142 = $l1 + 50; $t143 = (((ord($__hbM[$t140])) | (ord($__hbM[$t141]))) | ((int)(($l5 !== 0)))) & 1; if ($t142 + 1 > $__hbN) __oob($t142);
$__hbM[$t142] = chr($t143 & 255);
f2663($l6);
$t144 = $l1 + 40; $t145 = $l5; if ($t144 + 4 > $__hbN) __oob($t144);
$__hbM[$t144] = chr($t145 & 255); $__hbM[$t144 + 1] = chr(($t145 >> 8) & 255); $__hbM[$t144 + 2] = chr(($t145 >> 16) & 255); $__hbM[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l1 + 36; $t147 = $l7; if ($t146 + 4 > $__hbN) __oob($t146);
$__hbM[$t146] = chr($t147 & 255); $__hbM[$t146 + 1] = chr(($t147 >> 8) & 255); $__hbM[$t146 + 2] = chr(($t147 >> 16) & 255); $__hbM[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l1 + 32; $t149 = $l9; if ($t148 + 4 > $__hbN) __oob($t148);
$__hbM[$t148] = chr($t149 & 255); $__hbM[$t148 + 1] = chr(($t149 >> 8) & 255); $__hbM[$t148 + 2] = chr(($t149 >> 16) & 255); $__hbM[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l1 + 28; $t151 = $l11; if ($t150 + 4 > $__hbN) __oob($t150);
$__hbM[$t150] = chr($t151 & 255); $__hbM[$t150 + 1] = chr(($t151 >> 8) & 255); $__hbM[$t150 + 2] = chr(($t151 >> 16) & 255); $__hbM[$t150 + 3] = chr(($t151 >> 24) & 255);
$l11 = ($l1 + 56) & 0xFFFFFFFF;
break 2;
} while (false);
$l11 = ($l1 + 56) & 0xFFFFFFFF;
$t152 = ($l9 === 4294967295);
if ($t152) { break 1; }
$t153 = $l2 + 120; $t154 = $l7; if ($t153 + 4 > $__hbN) __oob($t153);
$__hbM[$t153] = chr($t154 & 255); $__hbM[$t153 + 1] = chr(($t154 >> 8) & 255); $__hbM[$t153 + 2] = chr(($t154 >> 16) & 255); $__hbM[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l2 + 116; $t156 = $l9; if ($t155 + 4 > $__hbN) __oob($t155);
$__hbM[$t155] = chr($t156 & 255); $__hbM[$t155 + 1] = chr(($t156 >> 8) & 255); $__hbM[$t155 + 2] = chr(($t156 >> 16) & 255); $__hbM[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l2 + 124; $t158 = $l5; if ($t157 + 4 > $__hbN) __oob($t157);
$__hbM[$t157] = chr($t158 & 255); $__hbM[$t157 + 1] = chr(($t158 >> 8) & 255); $__hbM[$t157 + 2] = chr(($t158 >> 16) & 255); $__hbM[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l2 + 40; $t160 = $l11; if ($t159 + 4 > $__hbN) __oob($t159);
$__hbM[$t159] = chr($t160 & 255); $__hbM[$t159 + 1] = chr(($t160 >> 8) & 255); $__hbM[$t159 + 2] = chr(($t160 >> 16) & 255); $__hbM[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l2 + 36; $t162 = ($l7 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t161 + 4 > $__hbN) __oob($t161);
$__hbM[$t161] = chr($t162 & 255); $__hbM[$t161 + 1] = chr(($t162 >> 8) & 255); $__hbM[$t161 + 2] = chr(($t162 >> 16) & 255); $__hbM[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l2 + 32; $t164 = $l7; if ($t163 + 4 > $__hbN) __oob($t163);
$__hbM[$t163] = chr($t164 & 255); $__hbM[$t163 + 1] = chr(($t164 >> 8) & 255); $__hbM[$t163 + 2] = chr(($t164 >> 16) & 255); $__hbM[$t163 + 3] = chr(($t164 >> 24) & 255);
f2742(($l2 + 80) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t165 = $l2 + 108; $t166 = 14; if ($t165 + 4 > $__hbN) __oob($t165);
$__hbM[$t165] = chr($t166 & 255); $__hbM[$t165 + 1] = chr(($t166 >> 8) & 255); $__hbM[$t165 + 2] = chr(($t166 >> 16) & 255); $__hbM[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l2 + 104; $t168 = 1106860; if ($t167 + 4 > $__hbN) __oob($t167);
$__hbM[$t167] = chr($t168 & 255); $__hbM[$t167 + 1] = chr(($t168 >> 8) & 255); $__hbM[$t167 + 2] = chr(($t168 >> 16) & 255); $__hbM[$t167 + 3] = chr(($t168 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1061323, ($l2 + 104) & 0xFFFFFFFF);
$t169 = f2632(($l2 + 32) & 0xFFFFFFFF);
$t170 = f2630($t169, ($l2 + 80) & 0xFFFFFFFF);
$t171 = f2633($t170, 1108143, 49);
$l5 = $t171;
f2666(($l2 + 116) & 0xFFFFFFFF);
$t172 = $l0; $t173 = $l5; if ($t172 + 4 > $__hbN) __oob($t172);
$__hbM[$t172] = chr($t173 & 255); $__hbM[$t172 + 1] = chr(($t173 >> 8) & 255); $__hbM[$t172 + 2] = chr(($t173 >> 16) & 255); $__hbM[$t172 + 3] = chr(($t173 >> 24) & 255);
break 2;
} while (false);
$t174 = $l1 + 24; $t175 = $l3; if ($t174 + 4 > $__hbN) __oob($t174);
$__hbM[$t174] = chr($t175 & 255); $__hbM[$t174 + 1] = chr(($t175 >> 8) & 255); $__hbM[$t174 + 2] = chr(($t175 >> 16) & 255); $__hbM[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l1 + 20; $t177 = $l4; if ($t176 + 4 > $__hbN) __oob($t176);
$__hbM[$t176] = chr($t177 & 255); $__hbM[$t176 + 1] = chr(($t177 >> 8) & 255); $__hbM[$t176 + 2] = chr(($t177 >> 16) & 255); $__hbM[$t176 + 3] = chr(($t177 >> 24) & 255);
do {
$t178 = $l1 + 44; if ($t178 + 4 > $__hbN) __oob($t178);
$t179 = ((unpack('V', $__hbM, $t178)[1]) !== 4294967295);
if ($t179) { break 1; }
$t180 = $l11; if ($t180 + 4 > $__hbN) __oob($t180);
$l5 = unpack('V', $__hbM, $t180)[1];
$t181 = $l2 + 84; $t182 = 14; if ($t181 + 4 > $__hbN) __oob($t181);
$__hbM[$t181] = chr($t182 & 255); $__hbM[$t181 + 1] = chr(($t182 >> 8) & 255); $__hbM[$t181 + 2] = chr(($t182 >> 16) & 255); $__hbM[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l2 + 80; $t184 = 1106860; if ($t183 + 4 > $__hbN) __oob($t183);
$__hbM[$t183] = chr($t184 & 255); $__hbM[$t183 + 1] = chr(($t184 >> 8) & 255); $__hbM[$t183 + 2] = chr(($t184 >> 16) & 255); $__hbM[$t183 + 3] = chr(($t184 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1061192, ($l2 + 80) & 0xFFFFFFFF);
$t185 = f2632(($l2 + 32) & 0xFFFFFFFF);
$t186 = f2628($t185, $l5, $l5);
$t187 = f2633($t186, 1107763, 54);
$t188 = $l0; $t189 = $t187; if ($t188 + 4 > $__hbN) __oob($t188);
$__hbM[$t188] = chr($t189 & 255); $__hbM[$t188 + 1] = chr(($t189 >> 8) & 255); $__hbM[$t188 + 2] = chr(($t189 >> 16) & 255); $__hbM[$t188 + 3] = chr(($t189 >> 24) & 255);
break 2;
} while (false);
f2697(($l2 + 32) & 0xFFFFFFFF, $l1);
$t190 = $l2 + 32; if ($t190 + 4 > $__hbN) __oob($t190);
$l11 = unpack('V', $__hbM, $t190)[1];
do {
$t191 = $l2 + 40; if ($t191 + 4 > $__hbN) __oob($t191);
$l5 = unpack('V', $__hbM, $t191)[1];
$t192 = $l5;
if ($t192) { break 1; }
$t193 = $l0; $t194 = $l11; if ($t193 + 4 > $__hbN) __oob($t193);
$__hbM[$t193] = chr($t194 & 255); $__hbM[$t193 + 1] = chr(($t194 >> 8) & 255); $__hbM[$t193 + 2] = chr(($t194 >> 16) & 255); $__hbM[$t193 + 3] = chr(($t194 >> 24) & 255);
break 2;
} while (false);
$t195 = $l2 + 44; if ($t195 + 8 > $__hbN) __oob($t195);
$t196 = $l2 + 56; $t197 = unpack('P', $__hbM, $t195)[1]; if ($t196 + 8 > $__hbN) __oob($t196);
__st64($__hbM, $t196, $t197);
$t198 = $l2 + 52; if ($t198 + 4 > $__hbN) __oob($t198);
$t199 = $l2 + 64; $t200 = unpack('V', $__hbM, $t198)[1]; if ($t199 + 4 > $__hbN) __oob($t199);
$__hbM[$t199] = chr($t200 & 255); $__hbM[$t199 + 1] = chr(($t200 >> 8) & 255); $__hbM[$t199 + 2] = chr(($t200 >> 16) & 255); $__hbM[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l2 + 36; if ($t201 + 4 > $__hbN) __oob($t201);
$l10 = unpack('V', $__hbM, $t201)[1];
f2686($l2, $l1);
$t202 = $l1 + 56; if ($t202 + 4 > $__hbN) __oob($t202);
$l7 = unpack('V', $__hbM, $t202)[1];
$t203 = $l1 + 24; if ($t203 + 4 > $__hbN) __oob($t203);
$l9 = unpack('V', $__hbM, $t203)[1];
do {
$t204 = $l2; if ($t204 + 4 > $__hbN) __oob($t204);
$t205 = unpack('V', $__hbM, $t204)[1];
if ($t205) { break 1; }
$t206 = $l2 + 64; if ($t206 + 4 > $__hbN) __oob($t206);
$t207 = $l0 + 28; $t208 = unpack('V', $__hbM, $t206)[1]; if ($t207 + 4 > $__hbN) __oob($t207);
$__hbM[$t207] = chr($t208 & 255); $__hbM[$t207 + 1] = chr(($t208 >> 8) & 255); $__hbM[$t207 + 2] = chr(($t208 >> 16) & 255); $__hbM[$t207 + 3] = chr(($t208 >> 24) & 255);
$t209 = $l2 + 56; if ($t209 + 8 > $__hbN) __oob($t209);
$t210 = $l0 + 20; $t211 = unpack('P', $__hbM, $t209)[1]; if ($t210 + 8 > $__hbN) __oob($t210);
__st64($__hbM, $t210, $t211);
$t212 = $l0 + 12; $t213 = $l10; if ($t212 + 4 > $__hbN) __oob($t212);
$__hbM[$t212] = chr($t213 & 255); $__hbM[$t212 + 1] = chr(($t213 >> 8) & 255); $__hbM[$t212 + 2] = chr(($t213 >> 16) & 255); $__hbM[$t212 + 3] = chr(($t213 >> 24) & 255);
$t214 = $l0 + 8; $t215 = $l11; if ($t214 + 4 > $__hbN) __oob($t214);
$__hbM[$t214] = chr($t215 & 255); $__hbM[$t214 + 1] = chr(($t215 >> 8) & 255); $__hbM[$t214 + 2] = chr(($t215 >> 16) & 255); $__hbM[$t214 + 3] = chr(($t215 >> 24) & 255);
$t216 = $l0 + 4; $t217 = ($l7 + $l9) & 0xFFFFFFFF; if ($t216 + 4 > $__hbN) __oob($t216);
$__hbM[$t216] = chr($t217 & 255); $__hbM[$t216 + 1] = chr(($t217 >> 8) & 255); $__hbM[$t216 + 2] = chr(($t217 >> 16) & 255); $__hbM[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l0; $t219 = ($l7 + $l3) & 0xFFFFFFFF; if ($t218 + 4 > $__hbN) __oob($t218);
$__hbM[$t218] = chr($t219 & 255); $__hbM[$t218 + 1] = chr(($t219 >> 8) & 255); $__hbM[$t218 + 2] = chr(($t219 >> 16) & 255); $__hbM[$t218 + 3] = chr(($t219 >> 24) & 255);
break 3;
} while (false);
$t220 = $l2 + 84; $t221 = 14; if ($t220 + 4 > $__hbN) __oob($t220);
$__hbM[$t220] = chr($t221 & 255); $__hbM[$t220 + 1] = chr(($t221 >> 8) & 255); $__hbM[$t220 + 2] = chr(($t221 >> 16) & 255); $__hbM[$t220 + 3] = chr(($t221 >> 24) & 255);
$t222 = $l2 + 80; $t223 = 1106860; if ($t222 + 4 > $__hbN) __oob($t222);
$__hbM[$t222] = chr($t223 & 255); $__hbM[$t222 + 1] = chr(($t223 >> 8) & 255); $__hbM[$t222 + 2] = chr(($t223 >> 16) & 255); $__hbM[$t222 + 3] = chr(($t223 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1061599, ($l2 + 80) & 0xFFFFFFFF);
$t224 = f2632(($l2 + 32) & 0xFFFFFFFF);
$l5 = ($l7 + $l9) & 0xFFFFFFFF;
$t225 = f2628($t224, $l5, $l5);
$t226 = f2633($t225, 1107706, 57);
$t227 = $l0; $t228 = $t226; if ($t227 + 4 > $__hbN) __oob($t227);
$__hbM[$t227] = chr($t228 & 255); $__hbM[$t227 + 1] = chr(($t228 >> 8) & 255); $__hbM[$t227 + 2] = chr(($t228 >> 16) & 255); $__hbM[$t227 + 3] = chr(($t228 >> 24) & 255);
} while (false);
$l5 = 0;
} while (false);
$t229 = $l0 + 16; $t230 = $l5; if ($t229 + 4 > $__hbN) __oob($t229);
$__hbM[$t229] = chr($t230 & 255); $__hbM[$t229 + 1] = chr(($t230 >> 8) & 255); $__hbM[$t229 + 2] = chr(($t230 >> 16) & 255); $__hbM[$t229 + 3] = chr(($t230 >> 24) & 255);
f2661($l1);
$__hbG0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
$l7 = 0;
break 2;
} while (false);
$l7 = $l9;
} while (false);
f2687($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f2686($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2758(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2687($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
$t0 = $l0 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l1 >= (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l0 + 20; $t4 = ($l1 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = (((unpack('V', $__hbM, $t5)[1]) + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 24; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
} while (false);
}

function f2688($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$t0 = $l1 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
do {
$t2 = ($l3 < $l2);
if ($t2) { break 1; }
$t3 = ($l3 > $l4);
if ($t3) { break 1; }
do {
$t4 = ($l2 === $l4);
if ($t4) { break 1; }
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = (($l1 + $l2) & 0xFFFFFFFF); if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = (__s32((__s8_32(ord($__hbM[$t6])))) <= __s32(4294967231));
if ($t7) { break 3; }
} while (false);
$t8 = ($l3 === $l4);
if ($t8) { break 1; }
$t9 = (($l1 + $l3) & 0xFFFFFFFF); if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = (__s32((__s8_32(ord($__hbM[$t9])))) <= __s32(4294967231));
if ($t10) { break 2; }
} while (false);
$t11 = $l0 + 4; $t12 = ($l3 - $l2) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = ($l1 + $l2) & 0xFFFFFFFF; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
return;
} while (false);
f2984($l1, $l4, $l2, $l3, 1106748);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2689($l0, $l1, $l2) {
do {
$t0 = (($l2 & 1) === 0);
if ($t0) { break 1; }
f2667($l0, $l1, $l2 >> (1 & 31));
return;
} while (false);
f2944($l0, $l1, $l2);
}

function f2690($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 28; $t1 = 14; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 24; $t3 = 1106860; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f2689(($l2 + 12) & 0xFFFFFFFF, 1062571, ($l2 + 24) & 0xFFFFFFFF);
$t4 = f2632(($l2 + 12) & 0xFFFFFFFF);
$t5 = f2628($t4, $l0, $l1);
$t6 = f2633($t5, 1107265, 58);
$l1 = $t6;
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}

function f2691($l0, $l1) {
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
$t0 = $l2 + 16; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$l3 = ($l0 + 16) & 0xFFFFFFFF;
$t2 = f2621($l3, ($l2 + 16) & 0xFFFFFFFF);
$l9 = $t2;
$t3 = $l2 + 20; $t4 = ($l2 + 16) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f2644($l0, 1, $l3);
$t5 = $l2 + 28; $t6 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 24; $t8 = ($l2 + 20) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f2760(($l2 + 8) & 0xFFFFFFFF, $l0, $l9, ($l2 + 24) & 0xFFFFFFFF, 1106024);
do {
$t9 = $l2 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l3 !== 1);
if ($t10) { break 1; }
$t11 = $l0; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
$t12 = $l2 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
$l6 = ($l4 + $l5) & 0xFFFFFFFF;
$t13 = $l6; if ($t13 + 1 > $__hbN) __oob($t13);
$l7 = ord($__hbM[$t13]);
$l8 = ((__shru64($l9, 25)) & 0xFFFFFFFF);
$t14 = $l6; $t15 = $l8; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l0 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = (((($l4 + ((unpack('V', $__hbM, $t16)[1]) & (($l5 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t18 = $l8; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l0 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l0 + 12; $t21 = ((unpack('V', $__hbM, $t19)[1]) + 1) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l0 + 8; $t24 = ((unpack('V', $__hbM, $t22)[1]) - ($l7 & 1)) & 0xFFFFFFFF; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = (((($l4 - (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); $t26 = $l1; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return ($l3 ^ 4294967295) & 1;
}

function f2692($l0) {
f2646($l0, $l0, 4, 8);
}

function f2693($l0, $l1) {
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
$l10 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
do {
$t1 = f2674($l1, 94);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
$t3 = f2674($l1, 36);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t5 = f2694($l1, 92, 98);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l4 = 2;
break 2;
} while (false);
do {
$t7 = f2694($l1, 92, 66);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$l4 = 3;
break 2;
} while (false);
do {
do {
$t9 = f2695($l1, 40, 63, 61);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
$t11 = f2695($l1, 40, 63, 33);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t13 = f2696($l1, 61);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$l4 = 2;
break 2;
} while (false);
do {
$t15 = f2696($l1, 33);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$l4 = 3;
break 2;
} while (false);
$t17 = $l0; $t18 = 255; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
break 4;
} while (false);
f2697(($l2 + 8) & 0xFFFFFFFF, $l1);
$t19 = $l2 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$l5 = unpack('V', $__hbM, $t19)[1];
do {
$t20 = $l2 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$l6 = unpack('V', $__hbM, $t20)[1];
$t21 = $l6;
if ($t21) { break 1; }
$t22 = $l0; $t23 = 254; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$t24 = $l0 + 4; $t25 = $l5; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
break 4;
} while (false);
$t26 = $l2 + 20; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l2 + 32; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l2 + 28; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l2 + 40; $t31 = unpack('V', $__hbM, $t29)[1]; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 12; if ($t32 + 4 > $__hbN) __oob($t32);
$l7 = unpack('V', $__hbM, $t32)[1];
$t33 = f2674($l1, 41);
$l8 = $t33;
$t34 = $l1 + 56; if ($t34 + 4 > $__hbN) __oob($t34);
$l9 = unpack('V', $__hbM, $t34)[1];
$t35 = $l1 + 24; if ($t35 + 4 > $__hbN) __oob($t35);
$l10 = ($l9 + (unpack('V', $__hbM, $t35)[1])) & 0xFFFFFFFF;
$l3 = ($l9 + $l3) & 0xFFFFFFFF;
do {
$t36 = $l8;
if ($t36) { break 1; }
$t37 = f2698($l3, $l10, 1106476, 20);
$l1 = $t37;
$t38 = $l0; $t39 = 254; if ($t38 + 1 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255);
$t40 = $l0 + 4; $t41 = $l1; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
break 4;
} while (false);
do {
do {
$t42 = $l1 + 52; if ($t42 + 4 > $__hbN) __oob($t42);
$l9 = unpack('V', $__hbM, $t42)[1];
$t43 = $l9 + 8; if ($t43 + 4 > $__hbN) __oob($t43);
$l8 = unpack('V', $__hbM, $t43)[1];
$t44 = $l8 + 16; if ($t44 + 4 > $__hbN) __oob($t44);
$l1 = unpack('V', $__hbM, $t44)[1];
$t45 = ($l1 < 36);
if ($t45) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t46 = $l8; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = ($l1 < (unpack('V', $__hbM, $t46)[1]));
if ($t47) { break 1; }
$t48 = $l8 + 16; $t49 = $l1; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
break 2;
} while (false);
$t50 = f2853($l9, 4, 36);
$l1 = $t50;
$t51 = ($l1 === 0);
if ($t51) { break 3; }
} while (false);
$t52 = $l1 + 16; $t53 = $l6; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 12; $t55 = $l7; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 8; $t57 = $l5; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 4; $t59 = $l10; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1; $t61 = $l3; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 32; if ($t62 + 8 > $__hbN) __oob($t62);
$t63 = $l1 + 20; $t64 = unpack('P', $__hbM, $t62)[1]; if ($t63 + 8 > $__hbN) __oob($t63);
__st64($__hbM, $t63, $t64);
$t65 = $l2 + 40; if ($t65 + 4 > $__hbN) __oob($t65);
$t66 = $l1 + 28; $t67 = unpack('V', $__hbM, $t65)[1]; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1 + 32; $t69 = $l4; if ($t68 + 1 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255);
$t70 = $l0 + 4; $t71 = $l1; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0; $t73 = 1; if ($t72 + 1 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255);
break 3;
} while (false);
$t74 = $l1 + 24; if ($t74 + 4 > $__hbN) __oob($t74);
$l6 = unpack('V', $__hbM, $t74)[1];
$t75 = $l1 + 56; if ($t75 + 4 > $__hbN) __oob($t75);
$l5 = unpack('V', $__hbM, $t75)[1];
do {
do {
$t76 = $l1 + 52; if ($t76 + 4 > $__hbN) __oob($t76);
$l9 = unpack('V', $__hbM, $t76)[1];
$t77 = $l9 + 8; if ($t77 + 4 > $__hbN) __oob($t77);
$l8 = unpack('V', $__hbM, $t77)[1];
$t78 = $l8 + 16; if ($t78 + 4 > $__hbN) __oob($t78);
$l1 = unpack('V', $__hbM, $t78)[1];
$t79 = ($l1 < 12);
if ($t79) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t80 = $l8; if ($t80 + 4 > $__hbN) __oob($t80);
$t81 = ($l1 < (unpack('V', $__hbM, $t80)[1]));
if ($t81) { break 1; }
$t82 = $l8 + 16; $t83 = $l1; if ($t82 + 4 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255); $__hbM[$t82 + 1] = chr(($t83 >> 8) & 255); $__hbM[$t82 + 2] = chr(($t83 >> 16) & 255); $__hbM[$t82 + 3] = chr(($t83 >> 24) & 255);
break 2;
} while (false);
$t84 = f2853($l9, 4, 12);
$l1 = $t84;
$t85 = ($l1 === 0);
if ($t85) { break 2; }
} while (false);
$t86 = $l1 + 8; $t87 = $l4; if ($t86 + 1 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255);
$t88 = $l1 + 4; $t89 = ($l5 + $l6) & 0xFFFFFFFF; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1; $t91 = ($l5 + $l3) & 0xFFFFFFFF; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 4; $t93 = $l1; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0; $t95 = 0; if ($t94 + 1 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f2694($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$l4 = 0;
f2758(($l3 + 8) & 0xFFFFFFFF, $l0, 0);
do {
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== $l1);
if ($t3) { break 1; }
f2758($l3, $l0, 1);
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l3 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== $l2);
if ($t7) { break 1; }
f2687($l0);
f2687($l0);
$l4 = 1;
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}

function f2695($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$l5 = 0;
f2758(($l4 + 24) & 0xFFFFFFFF, $l0, 0);
do {
$t0 = $l4 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l4 + 28; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== $l1);
if ($t3) { break 1; }
f2758(($l4 + 16) & 0xFFFFFFFF, $l0, 1);
$t4 = $l4 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l4 + 20; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== $l2);
if ($t7) { break 1; }
f2758(($l4 + 8) & 0xFFFFFFFF, $l0, 2);
$t8 = $l4 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l4 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) !== $l3);
if ($t11) { break 1; }
f2687($l0);
f2687($l0);
f2687($l0);
$l5 = 1;
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l5;
}

function f2696($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
f2758(($l2 + 24) & 0xFFFFFFFF, $l0, 0);
do {
$t0 = $l2 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 28; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 40);
if ($t3) { break 1; }
f2758(($l2 + 16) & 0xFFFFFFFF, $l0, 1);
$t4 = $l2 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l2 + 20; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== 63);
if ($t7) { break 1; }
f2758(($l2 + 8) & 0xFFFFFFFF, $l0, 2);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l2 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) !== 60);
if ($t11) { break 1; }
f2758($l2, $l0, 3);
$t12 = $l2; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ((unpack('V', $__hbM, $t12)[1]) !== 1);
if ($t13) { break 1; }
$t14 = $l2 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ((unpack('V', $__hbM, $t14)[1]) !== $l1);
if ($t15) { break 1; }
f2687($l0);
f2687($l0);
f2687($l0);
f2687($l0);
$l3 = 1;
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
}

