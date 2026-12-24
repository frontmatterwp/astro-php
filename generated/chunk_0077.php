<?php
namespace AstroValidation;
function f2710($l0, $l1) {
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
do {
do {
do {
do {
do {
$t0 = f2674($l1, 42);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = f2674($l1, 43);
$t3 = $t2;
if ($t3) { break 2; }
$t4 = f2674($l1, 63);
$t5 = $t4;
if ($t5) { break 3; }
$t6 = $l1 + 20; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1 + 24; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
do {
do {
do {
$t8 = f2674($l1, 123);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
f2704(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t10 = $l2 + 8; if ($t10 + 8 > $__hbN) __oob($t10);
$l6 = unpack('P', $__hbM, $t10)[1];
$t11 = ($l6 !== 2);
if ($t11) { break 1; }
$t12 = $l2 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = $l0 + 8; $t14 = -1; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l0; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
break 9;
} while (false);
do {
$t17 = ($l6 !== 1);
if ($t17) { break 1; }
$t18 = $l2 + 20; if ($t18 + 4 > $__hbN) __oob($t18);
$l5 = unpack('V', $__hbM, $t18)[1];
$l7 = $l5 << (32 & 63);
$t19 = $l2 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$l6 = $l7 | (unpack('V', $__hbM, $t19)[1]);
$t20 = f2674($l1, 125);
$t21 = $t20;
if ($t21) { break 4; }
$t22 = f2674($l1, 44);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$t24 = f2674($l1, 125);
$t25 = $t24;
if ($t25) { break 3; }
f2704(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t26 = $l2 + 8; if ($t26 + 8 > $__hbN) __oob($t26);
$l8 = unpack('P', $__hbM, $t26)[1];
$t27 = ($l8 !== 2);
if ($t27) { break 1; }
$t28 = $l2 + 16; if ($t28 + 4 > $__hbN) __oob($t28);
$l1 = unpack('V', $__hbM, $t28)[1];
$t29 = $l0 + 8; $t30 = -1; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
$t31 = $l0; $t32 = $l1; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
break 10;
} while (false);
$t33 = ($l8 !== 1);
if ($t33) { break 1; }
$t34 = $l2 + 20; if ($t34 + 4 > $__hbN) __oob($t34);
$l8 = unpack('V', $__hbM, $t34)[1];
$t35 = $l2 + 16; if ($t35 + 4 > $__hbN) __oob($t35);
$l9 = unpack('V', $__hbM, $t35)[1];
$t36 = f2674($l1, 125);
$t37 = ($t36 === 0);
if ($t37) { break 1; }
$l8 = $l8 << (32 & 63);
$l9 = $l8 | $l9;
$t38 = __ltu64($l9, $l6);
if ($t38) { break 8; }
do {
$t39 = __ltu64(($l8 | $l7), 9007199254740992);
if ($t39) { break 1; }
$t40 = $l1 + 56; if ($t40 + 4 > $__hbN) __oob($t40);
$l3 = unpack('V', $__hbM, $t40)[1];
$t41 = $l1 + 24; if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = f2721(($l3 + $l4) & 0xFFFFFFFF, ($l3 + (unpack('V', $__hbM, $t41)[1])) & 0xFFFFFFFF);
$l1 = $t42;
$t43 = $l0 + 8; $t44 = -1; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = $l0; $t46 = $l1; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
break 10;
} while (false);
$t47 = f2673($l1);
$t48 = $l0 + 24; $t49 = $t47; if ($t48 + 1 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255);
$t50 = $l0 + 16; $t51 = $l9; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l0 + 8; $t53 = 1; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
$t54 = $l0; $t55 = $l6; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
break 9;
} while (false);
$t56 = $l1 + 24; $t57 = $l4; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 20; $t59 = $l3; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
$t60 = $l0 + 8; $t61 = 2; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
break 7;
} while (false);
do {
$t62 = ($l5 > 2097151);
if ($t62) { break 1; }
$t63 = f2673($l1);
$t64 = $l0 + 24; $t65 = $t63; if ($t64 + 1 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255);
$t66 = $l0 + 8; $t67 = 0; if ($t66 + 8 > $__hbN) __oob($t66);
__st64($__hbM, $t66, $t67);
$t68 = $l0; $t69 = $l6; if ($t68 + 8 > $__hbN) __oob($t68);
__st64($__hbM, $t68, $t69);
break 7;
} while (false);
$t70 = $l1 + 56; if ($t70 + 4 > $__hbN) __oob($t70);
$l3 = unpack('V', $__hbM, $t70)[1];
$t71 = $l1 + 24; if ($t71 + 4 > $__hbN) __oob($t71);
$t72 = f2721(($l3 + $l4) & 0xFFFFFFFF, ($l3 + (unpack('V', $__hbM, $t71)[1])) & 0xFFFFFFFF);
$l1 = $t72;
$t73 = $l0 + 8; $t74 = -1; if ($t73 + 8 > $__hbN) __oob($t73);
__st64($__hbM, $t73, $t74);
$t75 = $l0; $t76 = $l1; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
break 6;
} while (false);
do {
$t77 = ($l5 > 2097151);
if ($t77) { break 1; }
$t78 = f2673($l1);
$t79 = $l0 + 24; $t80 = $t78; if ($t79 + 1 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255);
$t81 = $l0 + 16; $t82 = $l6; if ($t81 + 8 > $__hbN) __oob($t81);
__st64($__hbM, $t81, $t82);
$t83 = $l0 + 8; $t84 = 1; if ($t83 + 8 > $__hbN) __oob($t83);
__st64($__hbM, $t83, $t84);
$t85 = $l0; $t86 = $l6; if ($t85 + 8 > $__hbN) __oob($t85);
__st64($__hbM, $t85, $t86);
break 6;
} while (false);
$t87 = $l1 + 56; if ($t87 + 4 > $__hbN) __oob($t87);
$l3 = unpack('V', $__hbM, $t87)[1];
$t88 = $l1 + 24; if ($t88 + 4 > $__hbN) __oob($t88);
$t89 = f2721(($l3 + $l4) & 0xFFFFFFFF, ($l3 + (unpack('V', $__hbM, $t88)[1])) & 0xFFFFFFFF);
$l1 = $t89;
$t90 = $l0 + 8; $t91 = -1; if ($t90 + 8 > $__hbN) __oob($t90);
__st64($__hbM, $t90, $t91);
$t92 = $l0; $t93 = $l1; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
break 5;
} while (false);
$t94 = f2673($l1);
$l1 = $t94;
$t95 = $l0 + 8; $t96 = 0; if ($t95 + 8 > $__hbN) __oob($t95);
__st64($__hbM, $t95, $t96);
$t97 = $l0; $t98 = 0; if ($t97 + 8 > $__hbN) __oob($t97);
__st64($__hbM, $t97, $t98);
$t99 = $l0 + 24; $t100 = $l1; if ($t99 + 1 > $__hbN) __oob($t99);
$__hbM[$t99] = chr($t100 & 255);
break 4;
} while (false);
$t101 = f2673($l1);
$t102 = $l0 + 24; $t103 = $t101; if ($t102 + 1 > $__hbN) __oob($t102);
$__hbM[$t102] = chr($t103 & 255);
$t104 = $l0 + 8; $t105 = 0; if ($t104 + 8 > $__hbN) __oob($t104);
__st64($__hbM, $t104, $t105);
$t106 = $l0; $t107 = 1; if ($t106 + 8 > $__hbN) __oob($t106);
__st64($__hbM, $t106, $t107);
break 3;
} while (false);
$t108 = f2673($l1);
$t109 = $l0 + 24; $t110 = $t108; if ($t109 + 1 > $__hbN) __oob($t109);
$__hbM[$t109] = chr($t110 & 255);
$t111 = $l0 + 16; $t112 = 1; if ($t111 + 8 > $__hbN) __oob($t111);
__st64($__hbM, $t111, $t112);
$t113 = $l0 + 8; $t114 = 1; if ($t113 + 8 > $__hbN) __oob($t113);
__st64($__hbM, $t113, $t114);
$t115 = $l0; $t116 = 0; if ($t115 + 8 > $__hbN) __oob($t115);
__st64($__hbM, $t115, $t116);
break 2;
} while (false);
$t117 = $l1 + 56; if ($t117 + 4 > $__hbN) __oob($t117);
$l3 = unpack('V', $__hbM, $t117)[1];
$t118 = $l1 + 24; if ($t118 + 4 > $__hbN) __oob($t118);
$l1 = unpack('V', $__hbM, $t118)[1];
$t119 = $l2 + 28; $t120 = 14; if ($t119 + 4 > $__hbN) __oob($t119);
$__hbM[$t119] = chr($t120 & 255); $__hbM[$t119 + 1] = chr(($t120 >> 8) & 255); $__hbM[$t119 + 2] = chr(($t120 >> 16) & 255); $__hbM[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l2 + 24; $t122 = 1106860; if ($t121 + 4 > $__hbN) __oob($t121);
$__hbM[$t121] = chr($t122 & 255); $__hbM[$t121 + 1] = chr(($t122 >> 8) & 255); $__hbM[$t121 + 2] = chr(($t122 >> 16) & 255); $__hbM[$t121 + 3] = chr(($t122 >> 24) & 255);
f2689(($l2 + 8) & 0xFFFFFFFF, 1061385, ($l2 + 24) & 0xFFFFFFFF);
$t123 = f2632(($l2 + 8) & 0xFFFFFFFF);
$t124 = f2628($t123, ($l3 + $l4) & 0xFFFFFFFF, ($l3 + $l1) & 0xFFFFFFFF);
$t125 = f2633($t124, 1108016, 73);
$l1 = $t125;
$t126 = $l0 + 8; $t127 = -1; if ($t126 + 8 > $__hbN) __oob($t126);
__st64($__hbM, $t126, $t127);
$t128 = $l0; $t129 = $l1; if ($t128 + 4 > $__hbN) __oob($t128);
$__hbM[$t128] = chr($t129 & 255); $__hbM[$t128 + 1] = chr(($t129 >> 8) & 255); $__hbM[$t128 + 2] = chr(($t129 >> 16) & 255); $__hbM[$t128 + 3] = chr(($t129 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2711($l0) {
$l1 = 0;
do {
do {
$l0 = ((((($l0 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l0;
$l1 = ($l0 + 4294967260) & 0xFFFFFFFF;
$t0 = ($l1 > 27);
if ($t0) { break 1; }
$t1 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 134218993;
if ($t1) { break 2; }
} while (false);
$t2 = ((($l0 + 4294967205) & 0xFFFFFFFF) < 4);
if ($t2) { break 1; }
$t3 = ((($l0 + 4294967173) & 0xFFFFFFFF) <= 2);
if ($t3) { break 1; }
$s0 = 0;
return $s0;
} while (false);
return 1;
}

function f2712($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 16; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 12; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 44; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 36; $t7 = 14; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 32; $t9 = 1106860; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 40; $t11 = ($l4 + 12) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f2689(($l4 + 20) & 0xFFFFFFFF, 1062695, ($l4 + 32) & 0xFFFFFFFF);
$t12 = f2632(($l4 + 20) & 0xFFFFFFFF);
$t13 = f2628($t12, $l0, $l1);
$t14 = f2633($t13, 1106925, 77);
$l3 = $t14;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
}

function f2713($l0) {
$l1 = 0;
$l1 = 0;
do {
$t0 = (((($l0 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t0) { break 1; }
$t1 = f2679($l0);
$l1 = ((int)(($l0 === 95))) | (((int)(($l0 === 36))) | $t1);
} while (false);
return $l1;
}

function f2714($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l1 + 12; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2645(1108812, ($l1 + 12) & 0xFFFFFFFF);
$l0 = $t2;
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f2715($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2758(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2716($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l1 + 12; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2645(1108824, ($l1 + 12) & 0xFFFFFFFF);
$l0 = $t2;
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f2717($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 28; $t1 = 14; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 24; $t3 = 1106860; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f2689(($l2 + 12) & 0xFFFFFFFF, 1061359, ($l2 + 24) & 0xFFFFFFFF);
$t4 = f2632(($l2 + 12) & 0xFFFFFFFF);
$t5 = f2628($t4, $l0, $l1);
$t6 = f2633($t5, 1107323, 84);
$l1 = $t6;
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}

function f2718($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 24; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
do {
do {
do {
do {
$t2 = f2674($l1, 117);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
do {
do {
$t4 = $l2;
if ($t4) { break 1; }
f2733(($l3 + 64) & 0xFFFFFFFF, $l1, 4);
$t5 = $l3 + 64; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = (((unpack('V', $__hbM, $t5)[1]) & 1) === 0);
if ($t6) { break 2; }
$t7 = $l3 + 68; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
break 5;
} while (false);
$t8 = $l1 + 24; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 20; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
f2733(($l3 + 56) & 0xFFFFFFFF, $l1, 4);
do {
$t10 = $l3 + 56; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) !== 1);
if ($t11) { break 1; }
$t12 = $l3 + 60; if ($t12 + 4 > $__hbN) __oob($t12);
$l7 = unpack('V', $__hbM, $t12)[1];
$t13 = f2714($l7);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = f2694($l1, 92, 117);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
f2733(($l3 + 48) & 0xFFFFFFFF, $l1, 4);
$t17 = $l3 + 48; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ((unpack('V', $__hbM, $t17)[1]) !== 1);
if ($t18) { break 1; }
$t19 = $l3 + 52; if ($t19 + 4 > $__hbN) __oob($t19);
$l8 = unpack('V', $__hbM, $t19)[1];
$t20 = f2716($l8);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$t22 = $l0; $t23 = 1; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 4; $t25 = ((((($l7 << (10 & 31)) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
break 6;
} while (false);
$t26 = $l1 + 24; $t27 = $l2; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 20; $t29 = $l6; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
f2733(($l3 + 40) & 0xFFFFFFFF, $l1, 4);
do {
$t30 = $l3 + 40; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = ((unpack('V', $__hbM, $t30)[1]) !== 1);
if ($t31) { break 1; }
$t32 = $l3 + 44; if ($t32 + 4 > $__hbN) __oob($t32);
$l7 = unpack('V', $__hbM, $t32)[1];
$t33 = f2714($l7);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$t35 = $l0 + 4; $t36 = $l7; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0; $t38 = 1; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
break 6;
} while (false);
$t39 = $l1 + 24; $t40 = $l2; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 20; $t42 = $l6; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
f2733(($l3 + 32) & 0xFFFFFFFF, $l1, 4);
do {
$t43 = $l3 + 32; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = ((unpack('V', $__hbM, $t43)[1]) !== 1);
if ($t44) { break 1; }
$t45 = $l3 + 36; if ($t45 + 4 > $__hbN) __oob($t45);
$l7 = unpack('V', $__hbM, $t45)[1];
$t46 = f2716($l7);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$t48 = $l0 + 4; $t49 = $l7; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; $t51 = 1; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
break 6;
} while (false);
$t52 = $l1 + 24; $t53 = $l2; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 20; $t55 = $l6; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
f2733(($l3 + 24) & 0xFFFFFFFF, $l1, 4);
do {
$t56 = $l3 + 24; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = (((unpack('V', $__hbM, $t56)[1]) & 1) === 0);
if ($t57) { break 1; }
$t58 = $l3 + 28; if ($t58 + 4 > $__hbN) __oob($t58);
$l1 = unpack('V', $__hbM, $t58)[1];
break 5;
} while (false);
$t59 = $l1 + 24; if ($t59 + 4 > $__hbN) __oob($t59);
$l7 = unpack('V', $__hbM, $t59)[1];
$t60 = $l1 + 20; if ($t60 + 4 > $__hbN) __oob($t60);
$l8 = unpack('V', $__hbM, $t60)[1];
do {
$t61 = f2674($l1, 123);
$t62 = ($t61 === 0);
if ($t62) { break 1; }
$t63 = $l1 + 20; if ($t63 + 4 > $__hbN) __oob($t63);
$l9 = unpack('V', $__hbM, $t63)[1];
$t64 = $l1 + 24; if ($t64 + 4 > $__hbN) __oob($t64);
$l10 = unpack('V', $__hbM, $t64)[1];
$l2 = 0;
do {
do {
do {
while (true) {
f2686(($l3 + 16) & 0xFFFFFFFF, $l1);
$t65 = $l3 + 16; if ($t65 + 4 > $__hbN) __oob($t65);
$t66 = $l3 + 20; if ($t66 + 4 > $__hbN) __oob($t66);
f2615(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t65)[1], unpack('V', $__hbM, $t66)[1]);
$t67 = $l3 + 8; if ($t67 + 4 > $__hbN) __oob($t67);
$t68 = ((unpack('V', $__hbM, $t67)[1]) !== 1);
if ($t68) { break 2; }
$t69 = ($l2 > 268435455);
if ($t69) { break 3; }
$t70 = $l3 + 12; if ($t70 + 4 > $__hbN) __oob($t70);
$l6 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l2 = ((unpack('V', $__hbM, $t70)[1]) + $l6) & 0xFFFFFFFF;
$t71 = ($l2 < $l6);
if ($t71) { break 3; }
f2687($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t72 = $l1 + 20; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = ((unpack('V', $__hbM, $t72)[1]) !== $l9);
if ($t73) { break 2; }
$t74 = $l1 + 24; if ($t74 + 4 > $__hbN) __oob($t74);
$t75 = ((unpack('V', $__hbM, $t74)[1]) !== $l10);
if ($t75) { break 2; }
break 3;
} while (false);
$t76 = $l1 + 56; if ($t76 + 4 > $__hbN) __oob($t76);
$l2 = unpack('V', $__hbM, $t76)[1];
$t77 = $l1 + 24; if ($t77 + 4 > $__hbN) __oob($t77);
$t78 = f2732(($l2 + $l10) & 0xFFFFFFFF, ($l2 + (unpack('V', $__hbM, $t77)[1])) & 0xFFFFFFFF, 1106544, 3);
$l1 = $t78;
$t79 = $l0; $t80 = 2; if ($t79 + 4 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255); $__hbM[$t79 + 2] = chr(($t80 >> 16) & 255); $__hbM[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 4; $t82 = $l1; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
break 7;
} while (false);
$t83 = $l3 + 76; $t84 = $l2; if ($t83 + 4 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255); $__hbM[$t83 + 1] = chr(($t84 >> 8) & 255); $__hbM[$t83 + 2] = chr(($t84 >> 16) & 255); $__hbM[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = f2645(1117952, ($l3 + 76) & 0xFFFFFFFF);
$l6 = $t85;
$t86 = ($l6 === 0);
if ($t86) { break 1; }
$t87 = f2674($l1, 125);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
$t89 = $l0 + 4; $t90 = $l2; if ($t89 + 4 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255); $__hbM[$t89 + 2] = chr(($t90 >> 16) & 255); $__hbM[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0; $t92 = $l6; if ($t91 + 4 > $__hbN) __oob($t91);
$__hbM[$t91] = chr($t92 & 255); $__hbM[$t91 + 1] = chr(($t92 >> 8) & 255); $__hbM[$t91 + 2] = chr(($t92 >> 16) & 255); $__hbM[$t91 + 3] = chr(($t92 >> 24) & 255);
break 6;
} while (false);
$t93 = $l1 + 24; $t94 = $l7; if ($t93 + 4 > $__hbN) __oob($t93);
$__hbM[$t93] = chr($t94 & 255); $__hbM[$t93 + 1] = chr(($t94 >> 8) & 255); $__hbM[$t93 + 2] = chr(($t94 >> 16) & 255); $__hbM[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l1 + 20; $t96 = $l8; if ($t95 + 4 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255); $__hbM[$t95 + 1] = chr(($t96 >> 8) & 255); $__hbM[$t95 + 2] = chr(($t96 >> 16) & 255); $__hbM[$t95 + 3] = chr(($t96 >> 24) & 255);
} while (false);
$t97 = $l1 + 48; if ($t97 + 1 > $__hbN) __oob($t97);
$t98 = ord($__hbM[$t97]);
if ($t98) { break 2; }
$t99 = $l1 + 24; $t100 = $l5; if ($t99 + 4 > $__hbN) __oob($t99);
$__hbM[$t99] = chr($t100 & 255); $__hbM[$t99 + 1] = chr(($t100 >> 8) & 255); $__hbM[$t99 + 2] = chr(($t100 >> 16) & 255); $__hbM[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l1 + 20; $t102 = $l4; if ($t101 + 4 > $__hbN) __oob($t101);
$__hbM[$t101] = chr($t102 & 255); $__hbM[$t101 + 1] = chr(($t102 >> 8) & 255); $__hbM[$t101 + 2] = chr(($t102 >> 16) & 255); $__hbM[$t101 + 3] = chr(($t102 >> 24) & 255);
} while (false);
$t103 = $l0; $t104 = 0; if ($t103 + 4 > $__hbN) __oob($t103);
$__hbM[$t103] = chr($t104 & 255); $__hbM[$t103 + 1] = chr(($t104 >> 8) & 255); $__hbM[$t103 + 2] = chr(($t104 >> 16) & 255); $__hbM[$t103 + 3] = chr(($t104 >> 24) & 255);
break 3;
} while (false);
$t105 = $l1 + 56; if ($t105 + 4 > $__hbN) __oob($t105);
$l2 = unpack('V', $__hbM, $t105)[1];
$t106 = $l1 + 24; if ($t106 + 4 > $__hbN) __oob($t106);
$t107 = f2719(($l2 + $l5) & 0xFFFFFFFF, ($l2 + (unpack('V', $__hbM, $t106)[1])) & 0xFFFFFFFF);
$l1 = $t107;
$t108 = $l0; $t109 = 2; if ($t108 + 4 > $__hbN) __oob($t108);
$__hbM[$t108] = chr($t109 & 255); $__hbM[$t108 + 1] = chr(($t109 >> 8) & 255); $__hbM[$t108 + 2] = chr(($t109 >> 16) & 255); $__hbM[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l0 + 4; $t111 = $l1; if ($t110 + 4 > $__hbN) __oob($t110);
$__hbM[$t110] = chr($t111 & 255); $__hbM[$t110 + 1] = chr(($t111 >> 8) & 255); $__hbM[$t110 + 2] = chr(($t111 >> 16) & 255); $__hbM[$t110 + 3] = chr(($t111 >> 24) & 255);
break 2;
} while (false);
$t112 = $l0; $t113 = 1; if ($t112 + 4 > $__hbN) __oob($t112);
$__hbM[$t112] = chr($t113 & 255); $__hbM[$t112 + 1] = chr(($t113 >> 8) & 255); $__hbM[$t112 + 2] = chr(($t113 >> 16) & 255); $__hbM[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 4; $t115 = $l1; if ($t114 + 4 > $__hbN) __oob($t114);
$__hbM[$t114] = chr($t115 & 255); $__hbM[$t114 + 1] = chr(($t115 >> 8) & 255); $__hbM[$t114 + 2] = chr(($t115 >> 16) & 255); $__hbM[$t114 + 3] = chr(($t115 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 80) & 0xFFFFFFFF;
}

function f2719($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 28; $t1 = 14; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 24; $t3 = 1106860; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f2689(($l2 + 12) & 0xFFFFFFFF, 1062224, ($l2 + 24) & 0xFFFFFFFF);
$t4 = f2632(($l2 + 12) & 0xFFFFFFFF);
$t5 = f2628($t4, $l0, $l1);
$t6 = f2633($t5, 1108089, 54);
$l1 = $t6;
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}

function f2720($l0) {
$l1 = 0;
$l1 = 0;
do {
$t0 = (((($l0 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t0) { break 1; }
$t1 = f2680($l0);
$l1 = ((int)(($l0 === 36))) | $t1;
} while (false);
return $l1;
}

function f2721($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 28; $t1 = 14; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 24; $t3 = 1106860; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f2689(($l2 + 12) & 0xFFFFFFFF, 1061430, ($l2 + 24) & 0xFFFFFFFF);
$t4 = f2632(($l2 + 12) & 0xFFFFFFFF);
$t5 = f2628($t4, $l0, $l1);
$t6 = f2633($t5, 1108435, 38);
$l1 = $t6;
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}

function f2722($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 4; $t1 = 14; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; $t3 = 1106860; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f2689(($l2 + 12) & 0xFFFFFFFF, 1049948, $l2);
$t4 = f2632(($l2 + 12) & 0xFFFFFFFF);
$t5 = f2628($t4, $l0, $l1);
$l1 = $t5;
f2611(($l2 + 12) & 0xFFFFFFFF, 1106500, 3, 1106868, 2);
$t6 = $l2 + 28; $t7 = 121; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 24; $t9 = ($l2 + 12) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
f2689($l2, 1049505, ($l2 + 24) & 0xFFFFFFFF);
f1769(($l2 + 12) & 0xFFFFFFFF);
$t10 = f2765($l1, $l2);
$l1 = $t10;
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}

function f2723($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2686(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 0;
do {
do {
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (((unpack('V', $__hbM, $t0)[1]) & 1) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = (($l4 & 2097144) !== 48);
if ($t3) { break 1; }
$t4 = (((($l4 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t4) { break 2; }
f2687($l1);
$l5 = ($l4 + 4294967248) & 0xFFFFFFFF;
$l3 = 1;
break 2;
} while (false);
} while (false);
$t5 = $l0 + 4; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2724($l0, $l1) {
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
$l2 = ($__hbG0 - 176) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2686(($l2 + 56) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t0 = $l2 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 60; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 93);
if ($t3) { break 1; }
$t4 = $l1 + 49; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ord($__hbM[$t4]);
if ($t5) { break 2; }
$t6 = $l2 + 72; $t7 = 0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 64; $t9 = 4; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l1 + 52; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l2 + 76; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
while (true) {
$t13 = $l1 + 24; if ($t13 + 4 > $__hbN) __oob($t13);
$l3 = unpack('V', $__hbM, $t13)[1];
f2699(($l2 + 140) & 0xFFFFFFFF, $l1);
$t14 = $l2 + 144; if ($t14 + 4 > $__hbN) __oob($t14);
$l4 = unpack('V', $__hbM, $t14)[1];
do {
do {
do {
do {
do {
$t15 = $l2 + 140; if ($t15 + 1 > $__hbN) __oob($t15);
$l5 = ord($__hbM[$t15]);
$t16 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 1; } else { break 2; }
} while (false);
$t17 = $l0; $t18 = 0; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l2 + 64; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l2 + 143; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l2 + 140; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l0 + 1; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l2 + 72; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l2 + 151; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l2 + 148; if ($t28 + 8 > $__hbN) __oob($t28);
$t29 = $l0 + 9; $t30 = unpack('P', $__hbM, $t28)[1]; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
$t31 = $l2 + 155; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = $l0 + 16; $t33 = unpack('V', $__hbM, $t31)[1]; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
break 8;
} while (false);
$t34 = $l1 + 24; if ($t34 + 4 > $__hbN) __oob($t34);
$l6 = unpack('V', $__hbM, $t34)[1];
do {
$t35 = f2674($l1, 45);
$t36 = $t35;
if ($t36) { break 1; }
f2681(($l2 + 64) & 0xFFFFFFFF, $l5, $l4);
continue 5;
} while (false);
$t37 = $l1 + 24; if ($t37 + 4 > $__hbN) __oob($t37);
$l7 = unpack('V', $__hbM, $t37)[1];
$t38 = $l1 + 56; if ($t38 + 4 > $__hbN) __oob($t38);
$l8 = unpack('V', $__hbM, $t38)[1];
do {
do {
$t39 = $l1 + 52; if ($t39 + 4 > $__hbN) __oob($t39);
$l9 = unpack('V', $__hbM, $t39)[1];
$t40 = $l9 + 8; if ($t40 + 4 > $__hbN) __oob($t40);
$l10 = unpack('V', $__hbM, $t40)[1];
$t41 = $l10 + 16; if ($t41 + 4 > $__hbN) __oob($t41);
$l11 = unpack('V', $__hbM, $t41)[1];
$t42 = ($l11 < 16);
if ($t42) { break 1; }
$l11 = (($l11 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t43 = $l10; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = ($l11 < (unpack('V', $__hbM, $t43)[1]));
if ($t44) { break 1; }
$t45 = $l10 + 16; $t46 = $l11; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
break 2;
} while (false);
$t47 = f2853($l9, 4, 16);
$l11 = $t47;
$t48 = ($l11 === 0);
if ($t48) { break 3; }
} while (false);
$t49 = $l11 + 12; $t50 = 8; if ($t49 + 1 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255);
$t51 = $l11 + 8; $t52 = 45; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l11 + 4; $t54 = ($l8 + $l7) & 0xFFFFFFFF; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l11; $t56 = ($l8 + $l6) & 0xFFFFFFFF; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
f2699(($l2 + 140) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 144; if ($t57 + 4 > $__hbN) __oob($t57);
$l8 = unpack('V', $__hbM, $t57)[1];
do {
do {
$t58 = $l2 + 140; if ($t58 + 1 > $__hbN) __oob($t58);
$l10 = ord($__hbM[$t58]);
$t59 = ($l10 + 4294967042) & 0xFFFFFFFF;
if ($t59 === 0) { break 1; } elseif ($t59 === 1) { break 5; } else { break 2; }
} while (false);
$l4 = $l8;
break 2;
} while (false);
do {
do {
do {
$t60 = ($l5 !== 3);
if ($t60) { break 1; }
$t61 = ($l10 === 3);
if ($t61) { break 2; }
} while (false);
$t62 = $l1 + 48; if ($t62 + 1 > $__hbN) __oob($t62);
$t63 = ord($__hbM[$t62]);
if ($t63) { break 2; }
f2681(($l2 + 64) & 0xFFFFFFFF, $l5, $l4);
f2681(($l2 + 64) & 0xFFFFFFFF, 3, $l11);
f2681(($l2 + 64) & 0xFFFFFFFF, $l10, $l8);
continue 6;
} while (false);
do {
$t64 = $l8 + 8; if ($t64 + 4 > $__hbN) __oob($t64);
$l11 = unpack('V', $__hbM, $t64)[1];
$t65 = $l4 + 8; if ($t65 + 4 > $__hbN) __oob($t65);
$t66 = ($l11 < (unpack('V', $__hbM, $t65)[1]));
if ($t66) { break 1; }
$t67 = $l4; if ($t67 + 4 > $__hbN) __oob($t67);
$t68 = $l4 + 4; if ($t68 + 4 > $__hbN) __oob($t68);
$t69 = $l8; if ($t69 + 4 > $__hbN) __oob($t69);
$t70 = $l8 + 4; if ($t70 + 4 > $__hbN) __oob($t70);
f2787(($l2 + 48) & 0xFFFFFFFF, unpack('V', $__hbM, $t67)[1], unpack('V', $__hbM, $t68)[1], unpack('V', $__hbM, $t69)[1], unpack('V', $__hbM, $t70)[1]);
$t71 = $l4; if ($t71 + 8 > $__hbN) __oob($t71);
$t72 = $l2 + 96; $t73 = unpack('P', $__hbM, $t71)[1]; if ($t72 + 8 > $__hbN) __oob($t72);
__st64($__hbM, $t72, $t73);
$t74 = $l4 + 8; if ($t74 + 8 > $__hbN) __oob($t74);
$t75 = $l2 + 104; $t76 = unpack('P', $__hbM, $t74)[1]; if ($t75 + 8 > $__hbN) __oob($t75);
__st64($__hbM, $t75, $t76);
$t77 = $l8; if ($t77 + 8 > $__hbN) __oob($t77);
$t78 = $l2 + 80; $t79 = unpack('P', $__hbM, $t77)[1]; if ($t78 + 8 > $__hbN) __oob($t78);
__st64($__hbM, $t78, $t79);
$t80 = $l8 + 8; if ($t80 + 8 > $__hbN) __oob($t80);
$t81 = $l2 + 88; $t82 = unpack('P', $__hbM, $t80)[1]; if ($t81 + 8 > $__hbN) __oob($t81);
__st64($__hbM, $t81, $t82);
$t83 = $l2 + 52; if ($t83 + 4 > $__hbN) __oob($t83);
$l5 = unpack('V', $__hbM, $t83)[1];
$t84 = $l2 + 48; if ($t84 + 4 > $__hbN) __oob($t84);
$l3 = unpack('V', $__hbM, $t84)[1];
do {
do {
$t85 = $l1 + 52; if ($t85 + 4 > $__hbN) __oob($t85);
$l6 = unpack('V', $__hbM, $t85)[1];
$t86 = $l6 + 8; if ($t86 + 4 > $__hbN) __oob($t86);
$l11 = unpack('V', $__hbM, $t86)[1];
$t87 = $l11 + 16; if ($t87 + 4 > $__hbN) __oob($t87);
$l4 = unpack('V', $__hbM, $t87)[1];
$t88 = ($l4 < 40);
if ($t88) { break 1; }
$l4 = (($l4 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t89 = $l11; if ($t89 + 4 > $__hbN) __oob($t89);
$t90 = ($l4 < (unpack('V', $__hbM, $t89)[1]));
if ($t90) { break 1; }
$t91 = $l11 + 16; $t92 = $l4; if ($t91 + 4 > $__hbN) __oob($t91);
$__hbM[$t91] = chr($t92 & 255); $__hbM[$t91 + 1] = chr(($t92 >> 8) & 255); $__hbM[$t91 + 2] = chr(($t92 >> 16) & 255); $__hbM[$t91 + 3] = chr(($t92 >> 24) & 255);
break 2;
} while (false);
$t93 = f2853($l6, 4, 40);
$l4 = $t93;
$t94 = ($l4 === 0);
if ($t94) { break 5; }
} while (false);
$t95 = $l4 + 4; $t96 = $l5; if ($t95 + 4 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255); $__hbM[$t95 + 1] = chr(($t96 >> 8) & 255); $__hbM[$t95 + 2] = chr(($t96 >> 16) & 255); $__hbM[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l4; $t98 = $l3; if ($t97 + 4 > $__hbN) __oob($t97);
$__hbM[$t97] = chr($t98 & 255); $__hbM[$t97 + 1] = chr(($t98 >> 8) & 255); $__hbM[$t97 + 2] = chr(($t98 >> 16) & 255); $__hbM[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l2 + 96; if ($t99 + 8 > $__hbN) __oob($t99);
$t100 = $l4 + 8; $t101 = unpack('P', $__hbM, $t99)[1]; if ($t100 + 8 > $__hbN) __oob($t100);
__st64($__hbM, $t100, $t101);
$t102 = $l2 + 104; if ($t102 + 8 > $__hbN) __oob($t102);
$t103 = $l4 + 16; $t104 = unpack('P', $__hbM, $t102)[1]; if ($t103 + 8 > $__hbN) __oob($t103);
__st64($__hbM, $t103, $t104);
$t105 = $l2 + 80; if ($t105 + 8 > $__hbN) __oob($t105);
$t106 = $l4 + 24; $t107 = unpack('P', $__hbM, $t105)[1]; if ($t106 + 8 > $__hbN) __oob($t106);
__st64($__hbM, $t106, $t107);
$t108 = $l2 + 88; if ($t108 + 8 > $__hbN) __oob($t108);
$t109 = $l4 + 32; $t110 = unpack('P', $__hbM, $t108)[1]; if ($t109 + 8 > $__hbN) __oob($t109);
__st64($__hbM, $t109, $t110);
f2681(($l2 + 64) & 0xFFFFFFFF, 0, $l4);
continue 6;
} while (false);
$t111 = $l1 + 56; if ($t111 + 4 > $__hbN) __oob($t111);
$l4 = unpack('V', $__hbM, $t111)[1];
$t112 = $l1 + 24; if ($t112 + 4 > $__hbN) __oob($t112);
$l1 = ($l4 + (unpack('V', $__hbM, $t112)[1])) & 0xFFFFFFFF;
$l4 = ($l4 + $l6) & 0xFFFFFFFF;
do {
$t113 = ($l11 !== 45);
if ($t113) { break 1; }
$t114 = $l2 + 120; $t115 = 14; if ($t114 + 4 > $__hbN) __oob($t114);
$__hbM[$t114] = chr($t115 & 255); $__hbM[$t114 + 1] = chr(($t115 >> 8) & 255); $__hbM[$t114 + 2] = chr(($t115 >> 16) & 255); $__hbM[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l2 + 116; $t117 = 1106860; if ($t116 + 4 > $__hbN) __oob($t116);
$__hbM[$t116] = chr($t117 & 255); $__hbM[$t116 + 1] = chr(($t117 >> 8) & 255); $__hbM[$t116 + 2] = chr(($t117 >> 16) & 255); $__hbM[$t116 + 3] = chr(($t117 >> 24) & 255);
f2689(($l2 + 140) & 0xFFFFFFFF, 1061526, ($l2 + 116) & 0xFFFFFFFF);
$t118 = f2632(($l2 + 140) & 0xFFFFFFFF);
$t119 = f2628($t118, $l4, $l1);
$t120 = f2633($t119, 1108653, 61);
$l4 = $t120;
break 3;
} while (false);
$t121 = f2725($l4, $l1, 1106658, 10);
$l4 = $t121;
break 2;
} while (false);
$t122 = $l1 + 56; if ($t122 + 4 > $__hbN) __oob($t122);
$l4 = unpack('V', $__hbM, $t122)[1];
$t123 = $l1 + 24; if ($t123 + 4 > $__hbN) __oob($t123);
$l1 = unpack('V', $__hbM, $t123)[1];
$t124 = $l2 + 120; $t125 = 14; if ($t124 + 4 > $__hbN) __oob($t124);
$__hbM[$t124] = chr($t125 & 255); $__hbM[$t124 + 1] = chr(($t125 >> 8) & 255); $__hbM[$t124 + 2] = chr(($t125 >> 16) & 255); $__hbM[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l2 + 116; $t127 = 1106860; if ($t126 + 4 > $__hbN) __oob($t126);
$__hbM[$t126] = chr($t127 & 255); $__hbM[$t126 + 1] = chr(($t127 >> 8) & 255); $__hbM[$t126 + 2] = chr(($t127 >> 16) & 255); $__hbM[$t126 + 3] = chr(($t127 >> 24) & 255);
f2689(($l2 + 140) & 0xFFFFFFFF, 1061848, ($l2 + 116) & 0xFFFFFFFF);
$t128 = f2632(($l2 + 140) & 0xFFFFFFFF);
$t129 = f2628($t128, ($l4 + $l3) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t130 = f2633($t129, 1108192, 102);
$l4 = $t130;
} while (false);
$t131 = $l0; $t132 = 255; if ($t131 + 1 > $__hbN) __oob($t131);
$__hbM[$t131] = chr($t132 & 255);
$t133 = $l0 + 4; $t134 = $l4; if ($t133 + 4 > $__hbN) __oob($t133);
$__hbM[$t133] = chr($t134 & 255); $__hbM[$t133 + 1] = chr(($t134 >> 8) & 255); $__hbM[$t133 + 2] = chr(($t134 >> 16) & 255); $__hbM[$t133 + 3] = chr(($t134 >> 24) & 255);
break 6;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2681(($l2 + 64) & 0xFFFFFFFF, $l5, $l4);
f2681(($l2 + 64) & 0xFFFFFFFF, 3, $l11);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t135 = $l0 + 12; $t136 = 0; if ($t135 + 4 > $__hbN) __oob($t135);
$__hbM[$t135] = chr($t136 & 255); $__hbM[$t135 + 1] = chr(($t136 >> 8) & 255); $__hbM[$t135 + 2] = chr(($t136 >> 16) & 255); $__hbM[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l0 + 4; $t138 = 4; if ($t137 + 8 > $__hbN) __oob($t137);
__st64($__hbM, $t137, $t138);
$t139 = $l0; $t140 = 0; if ($t139 + 1 > $__hbN) __oob($t139);
$__hbM[$t139] = chr($t140 & 255);
$t141 = $l1 + 52; if ($t141 + 4 > $__hbN) __oob($t141);
$t142 = $l0 + 16; $t143 = unpack('V', $__hbM, $t141)[1]; if ($t142 + 4 > $__hbN) __oob($t142);
$__hbM[$t142] = chr($t143 & 255); $__hbM[$t142 + 1] = chr(($t143 >> 8) & 255); $__hbM[$t142 + 2] = chr(($t143 >> 16) & 255); $__hbM[$t142 + 3] = chr(($t143 >> 24) & 255);
break 2;
} while (false);
f2726(($l2 + 140) & 0xFFFFFFFF, $l1);
$t144 = $l2 + 144; if ($t144 + 4 > $__hbN) __oob($t144);
$l4 = unpack('V', $__hbM, $t144)[1];
do {
do {
do {
$t145 = $l2 + 140; if ($t145 + 1 > $__hbN) __oob($t145);
$l11 = ord($__hbM[$t145]);
$t146 = ($l11 + 4294967042) & 0xFFFFFFFF;
if ($t146 === 0) { break 1; } elseif ($t146 === 1) { break 3; } else { break 2; }
} while (false);
$t147 = $l0; $t148 = 255; if ($t147 + 1 > $__hbN) __oob($t147);
$__hbM[$t147] = chr($t148 & 255);
$t149 = $l0 + 4; $t150 = $l4; if ($t149 + 4 > $__hbN) __oob($t149);
$__hbM[$t149] = chr($t150 & 255); $__hbM[$t149 + 1] = chr(($t150 >> 8) & 255); $__hbM[$t149 + 2] = chr(($t150 >> 16) & 255); $__hbM[$t149 + 3] = chr(($t150 >> 24) & 255);
break 3;
} while (false);
f2727($l0, $l1, $l11, $l4);
break 2;
} while (false);
f2728(($l2 + 140) & 0xFFFFFFFF, $l1);
$t151 = $l2 + 144; if ($t151 + 4 > $__hbN) __oob($t151);
$l4 = unpack('V', $__hbM, $t151)[1];
do {
do {
do {
do {
do {
do {
$t152 = $l2 + 140; if ($t152 + 1 > $__hbN) __oob($t152);
$l11 = ord($__hbM[$t152]);
$t153 = ($l11 + 4294967042) & 0xFFFFFFFF;
if ($t153 === 0) { break 1; } elseif ($t153 === 1) { break 3; } else { break 2; }
} while (false);
$t154 = $l0; $t155 = 255; if ($t154 + 1 > $__hbN) __oob($t154);
$__hbM[$t154] = chr($t155 & 255);
$t156 = $l0 + 4; $t157 = $l4; if ($t156 + 4 > $__hbN) __oob($t156);
$__hbM[$t156] = chr($t157 & 255); $__hbM[$t156 + 1] = chr(($t157 >> 8) & 255); $__hbM[$t156 + 2] = chr(($t157 >> 16) & 255); $__hbM[$t156 + 3] = chr(($t157 >> 24) & 255);
break 6;
} while (false);
f2686(($l2 + 40) & 0xFFFFFFFF, $l1);
$t158 = $l2 + 44; if ($t158 + 4 > $__hbN) __oob($t158);
$l5 = unpack('V', $__hbM, $t158)[1];
$t159 = $l2 + 40; if ($t159 + 4 > $__hbN) __oob($t159);
$l3 = (int)(((unpack('V', $__hbM, $t159)[1]) !== 1));
$t160 = $l3;
if ($t160) { break 2; }
$t161 = ($l5 !== 38);
if ($t161) { break 2; }
f2715(($l2 + 16) & 0xFFFFFFFF, $l1);
$t162 = $l2 + 16; if ($t162 + 4 > $__hbN) __oob($t162);
$t163 = ((unpack('V', $__hbM, $t162)[1]) !== 1);
if ($t163) { break 3; }
$t164 = $l2 + 20; if ($t164 + 4 > $__hbN) __oob($t164);
$t165 = ((unpack('V', $__hbM, $t164)[1]) !== 38);
if ($t165) { break 3; }
$t166 = $l2 + 168; $t167 = 0; if ($t166 + 4 > $__hbN) __oob($t166);
$__hbM[$t166] = chr($t167 & 255); $__hbM[$t166 + 1] = chr(($t167 >> 8) & 255); $__hbM[$t166 + 2] = chr(($t167 >> 16) & 255); $__hbM[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l2 + 160; $t169 = 4; if ($t168 + 8 > $__hbN) __oob($t168);
__st64($__hbM, $t168, $t169);
$t170 = $l1 + 52; if ($t170 + 4 > $__hbN) __oob($t170);
$t171 = $l2 + 172; $t172 = unpack('V', $__hbM, $t170)[1]; if ($t171 + 4 > $__hbN) __oob($t171);
$__hbM[$t171] = chr($t172 & 255); $__hbM[$t171 + 1] = chr(($t172 >> 8) & 255); $__hbM[$t171 + 2] = chr(($t172 >> 16) & 255); $__hbM[$t171 + 3] = chr(($t172 >> 24) & 255);
f2681(($l2 + 160) & 0xFFFFFFFF, $l11, $l4);
do {
do {
while (true) {
f2686(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
$t173 = $l2 + 8; if ($t173 + 4 > $__hbN) __oob($t173);
$t174 = ((unpack('V', $__hbM, $t173)[1]) !== 1);
if ($t174) { break 1; }
$t175 = $l2 + 12; if ($t175 + 4 > $__hbN) __oob($t175);
$t176 = ((unpack('V', $__hbM, $t175)[1]) === 93);
if ($t176) { break 2; }
} while (false);
$t177 = f2694($l1, 38, 38);
$t178 = ($t177 === 0);
if ($t178) { break 5; }
$t179 = $l1 + 24; if ($t179 + 4 > $__hbN) __oob($t179);
$l4 = unpack('V', $__hbM, $t179)[1];
$t180 = f2674($l1, 38);
$t181 = $t180;
if ($t181) { break 2; }
f2728(($l2 + 140) & 0xFFFFFFFF, $l1);
$t182 = $l2 + 144; if ($t182 + 4 > $__hbN) __oob($t182);
$l4 = unpack('V', $__hbM, $t182)[1];
$t183 = $l2 + 140; if ($t183 + 1 > $__hbN) __oob($t183);
$l11 = ord($__hbM[$t183]);
$t184 = ($l11 + 4294967042) & 0xFFFFFFFF;
if ($t184 === 0) { break 6; } elseif ($t184 === 1) { break 5; } else { break 3; }
} while (false);
$t185 = $l0; $t186 = 1; if ($t185 + 1 > $__hbN) __oob($t185);
$__hbM[$t185] = chr($t186 & 255);
$t187 = $l2 + 160; if ($t187 + 8 > $__hbN) __oob($t187);
$t188 = $l2 + 143; $t189 = unpack('P', $__hbM, $t187)[1]; if ($t188 + 8 > $__hbN) __oob($t188);
__st64($__hbM, $t188, $t189);
$t190 = $l2 + 140; if ($t190 + 8 > $__hbN) __oob($t190);
$t191 = $l0 + 1; $t192 = unpack('P', $__hbM, $t190)[1]; if ($t191 + 8 > $__hbN) __oob($t191);
__st64($__hbM, $t191, $t192);
$t193 = $l2 + 168; if ($t193 + 8 > $__hbN) __oob($t193);
$t194 = $l2 + 151; $t195 = unpack('P', $__hbM, $t193)[1]; if ($t194 + 8 > $__hbN) __oob($t194);
__st64($__hbM, $t194, $t195);
$t196 = $l2 + 148; if ($t196 + 8 > $__hbN) __oob($t196);
$t197 = $l0 + 9; $t198 = unpack('P', $__hbM, $t196)[1]; if ($t197 + 8 > $__hbN) __oob($t197);
__st64($__hbM, $t197, $t198);
$t199 = $l2 + 155; if ($t199 + 4 > $__hbN) __oob($t199);
$t200 = $l0 + 16; $t201 = unpack('V', $__hbM, $t199)[1]; if ($t200 + 4 > $__hbN) __oob($t200);
$__hbM[$t200] = chr($t201 & 255); $__hbM[$t200 + 1] = chr(($t201 >> 8) & 255); $__hbM[$t200 + 2] = chr(($t201 >> 16) & 255); $__hbM[$t200 + 3] = chr(($t201 >> 24) & 255);
break 10;
} while (false);
$t202 = $l1 + 56; if ($t202 + 4 > $__hbN) __oob($t202);
$l11 = unpack('V', $__hbM, $t202)[1];
$t203 = $l1 + 24; if ($t203 + 4 > $__hbN) __oob($t203);
$l1 = unpack('V', $__hbM, $t203)[1];
$t204 = $l2 + 100; $t205 = 14; if ($t204 + 4 > $__hbN) __oob($t204);
$__hbM[$t204] = chr($t205 & 255); $__hbM[$t204 + 1] = chr(($t205 >> 8) & 255); $__hbM[$t204 + 2] = chr(($t205 >> 16) & 255); $__hbM[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l2 + 96; $t207 = 1106860; if ($t206 + 4 > $__hbN) __oob($t206);
$__hbM[$t206] = chr($t207 & 255); $__hbM[$t206 + 1] = chr(($t207 >> 8) & 255); $__hbM[$t206 + 2] = chr(($t207 >> 16) & 255); $__hbM[$t206 + 3] = chr(($t207 >> 24) & 255);
f2689(($l2 + 140) & 0xFFFFFFFF, 1061637, ($l2 + 96) & 0xFFFFFFFF);
$t208 = f2632(($l2 + 140) & 0xFFFFFFFF);
$t209 = f2628($t208, ($l11 + $l4) & 0xFFFFFFFF, ($l11 + $l1) & 0xFFFFFFFF);
$t210 = f2633($t209, 1108516, 63);
$l4 = $t210;
break 4;
} while (false);
f2681(($l2 + 160) & 0xFFFFFFFF, $l11, $l4);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t211 = $l1 + 56; if ($t211 + 4 > $__hbN) __oob($t211);
$t212 = $l1 + 24; if ($t212 + 4 > $__hbN) __oob($t212);
$l1 = ((unpack('V', $__hbM, $t211)[1]) + (unpack('V', $__hbM, $t212)[1])) & 0xFFFFFFFF;
$t213 = f2729($l1, $l1, 1106668, 18);
$l4 = $t213;
} while (false);
$t214 = $l0; $t215 = 255; if ($t214 + 1 > $__hbN) __oob($t214);
$__hbM[$t214] = chr($t215 & 255);
$t216 = $l0 + 4; $t217 = $l4; if ($t216 + 4 > $__hbN) __oob($t216);
$__hbM[$t216] = chr($t217 & 255); $__hbM[$t216 + 1] = chr(($t217 >> 8) & 255); $__hbM[$t216 + 2] = chr(($t217 >> 16) & 255); $__hbM[$t216 + 3] = chr(($t217 >> 24) & 255);
break 5;
} while (false);
$t218 = $l1 + 56; if ($t218 + 4 > $__hbN) __oob($t218);
$l4 = unpack('V', $__hbM, $t218)[1];
$t219 = $l1 + 24; if ($t219 + 4 > $__hbN) __oob($t219);
$l1 = unpack('V', $__hbM, $t219)[1];
$t220 = $l2 + 100; $t221 = 14; if ($t220 + 4 > $__hbN) __oob($t220);
$__hbM[$t220] = chr($t221 & 255); $__hbM[$t220 + 1] = chr(($t221 >> 8) & 255); $__hbM[$t220 + 2] = chr(($t221 >> 16) & 255); $__hbM[$t220 + 3] = chr(($t221 >> 24) & 255);
$t222 = $l2 + 96; $t223 = 1106860; if ($t222 + 4 > $__hbN) __oob($t222);
$__hbM[$t222] = chr($t223 & 255); $__hbM[$t222 + 1] = chr(($t223 >> 8) & 255); $__hbM[$t222 + 2] = chr(($t223 >> 16) & 255); $__hbM[$t222 + 3] = chr(($t223 >> 24) & 255);
f2689(($l2 + 140) & 0xFFFFFFFF, 1061784, ($l2 + 96) & 0xFFFFFFFF);
$t224 = f2632(($l2 + 140) & 0xFFFFFFFF);
$l1 = ($l4 + $l1) & 0xFFFFFFFF;
$t225 = f2628($t224, $l1, $l1);
$t226 = f2633($t225, 1107909, 56);
$l1 = $t226;
$t227 = $l0; $t228 = 255; if ($t227 + 1 > $__hbN) __oob($t227);
$__hbM[$t227] = chr($t228 & 255);
$t229 = $l0 + 4; $t230 = $l1; if ($t229 + 4 > $__hbN) __oob($t229);
$__hbM[$t229] = chr($t230 & 255); $__hbM[$t229 + 1] = chr(($t230 >> 8) & 255); $__hbM[$t229 + 2] = chr(($t230 >> 16) & 255); $__hbM[$t229 + 3] = chr(($t230 >> 24) & 255);
break 4;
} while (false);
$t231 = $l3;
if ($t231) { break 1; }
$t232 = ($l5 !== 45);
if ($t232) { break 1; }
f2715(($l2 + 32) & 0xFFFFFFFF, $l1);
$t233 = $l2 + 32; if ($t233 + 4 > $__hbN) __oob($t233);
$t234 = ((unpack('V', $__hbM, $t233)[1]) !== 1);
if ($t234) { break 1; }
$t235 = $l2 + 36; if ($t235 + 4 > $__hbN) __oob($t235);
$t236 = ((unpack('V', $__hbM, $t235)[1]) === 45);
if ($t236) { break 2; }
} while (false);
f2727($l0, $l1, $l11, $l4);
break 2;
} while (false);
$t237 = $l2 + 132; $t238 = 0; if ($t237 + 4 > $__hbN) __oob($t237);
$__hbM[$t237] = chr($t238 & 255); $__hbM[$t237 + 1] = chr(($t238 >> 8) & 255); $__hbM[$t237 + 2] = chr(($t238 >> 16) & 255); $__hbM[$t237 + 3] = chr(($t238 >> 24) & 255);
$t239 = $l2 + 124; $t240 = 4; if ($t239 + 8 > $__hbN) __oob($t239);
__st64($__hbM, $t239, $t240);
$t241 = $l1 + 52; if ($t241 + 4 > $__hbN) __oob($t241);
$t242 = $l2 + 136; $t243 = unpack('V', $__hbM, $t241)[1]; if ($t242 + 4 > $__hbN) __oob($t242);
$__hbM[$t242] = chr($t243 & 255); $__hbM[$t242 + 1] = chr(($t243 >> 8) & 255); $__hbM[$t242 + 2] = chr(($t243 >> 16) & 255); $__hbM[$t242 + 3] = chr(($t243 >> 24) & 255);
f2681(($l2 + 124) & 0xFFFFFFFF, $l11, $l4);
do {
do {
while (true) {
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
$t244 = $l2 + 24; if ($t244 + 4 > $__hbN) __oob($t244);
$t245 = ((unpack('V', $__hbM, $t244)[1]) !== 1);
if ($t245) { break 1; }
$t246 = $l2 + 28; if ($t246 + 4 > $__hbN) __oob($t246);
$t247 = ((unpack('V', $__hbM, $t246)[1]) === 93);
if ($t247) { break 4; }
} while (false);
do {
$t248 = f2694($l1, 45, 45);
$t249 = ($t248 === 0);
if ($t249) { break 1; }
f2728(($l2 + 140) & 0xFFFFFFFF, $l1);
$t250 = $l2 + 144; if ($t250 + 4 > $__hbN) __oob($t250);
$l4 = unpack('V', $__hbM, $t250)[1];
do {
$t251 = $l2 + 140; if ($t251 + 1 > $__hbN) __oob($t251);
$l11 = ord($__hbM[$t251]);
$t252 = ($l11 + 4294967042) & 0xFFFFFFFF;
if ($t252 === 0) { break 4; } elseif ($t252 === 1) { break 2; } else { break 1; }
} while (false);
f2681(($l2 + 124) & 0xFFFFFFFF, $l11, $l4);
continue 2;
} while (false);
break;
}
$t253 = $l1 + 56; if ($t253 + 4 > $__hbN) __oob($t253);
$t254 = $l1 + 24; if ($t254 + 4 > $__hbN) __oob($t254);
$l1 = ((unpack('V', $__hbM, $t253)[1]) + (unpack('V', $__hbM, $t254)[1])) & 0xFFFFFFFF;
$t255 = f2729($l1, $l1, 1106641, 17);
$l4 = $t255;
} while (false);
$t256 = $l0; $t257 = 255; if ($t256 + 1 > $__hbN) __oob($t256);
$__hbM[$t256] = chr($t257 & 255);
$t258 = $l0 + 4; $t259 = $l4; if ($t258 + 4 > $__hbN) __oob($t258);
$__hbM[$t258] = chr($t259 & 255); $__hbM[$t258 + 1] = chr(($t259 >> 8) & 255); $__hbM[$t258 + 2] = chr(($t259 >> 16) & 255); $__hbM[$t258 + 3] = chr(($t259 >> 24) & 255);
break 2;
} while (false);
$t260 = $l0; $t261 = 2; if ($t260 + 1 > $__hbN) __oob($t260);
$__hbM[$t260] = chr($t261 & 255);
$t262 = $l2 + 124; if ($t262 + 8 > $__hbN) __oob($t262);
$t263 = $l2 + 143; $t264 = unpack('P', $__hbM, $t262)[1]; if ($t263 + 8 > $__hbN) __oob($t263);
__st64($__hbM, $t263, $t264);
$t265 = $l2 + 140; if ($t265 + 8 > $__hbN) __oob($t265);
$t266 = $l0 + 1; $t267 = unpack('P', $__hbM, $t265)[1]; if ($t266 + 8 > $__hbN) __oob($t266);
__st64($__hbM, $t266, $t267);
$t268 = $l2 + 132; if ($t268 + 8 > $__hbN) __oob($t268);
$t269 = $l2 + 151; $t270 = unpack('P', $__hbM, $t268)[1]; if ($t269 + 8 > $__hbN) __oob($t269);
__st64($__hbM, $t269, $t270);
$t271 = $l2 + 148; if ($t271 + 8 > $__hbN) __oob($t271);
$t272 = $l0 + 9; $t273 = unpack('P', $__hbM, $t271)[1]; if ($t272 + 8 > $__hbN) __oob($t272);
__st64($__hbM, $t272, $t273);
$t274 = $l2 + 155; if ($t274 + 4 > $__hbN) __oob($t274);
$t275 = $l0 + 16; $t276 = unpack('V', $__hbM, $t274)[1]; if ($t275 + 4 > $__hbN) __oob($t275);
$__hbM[$t275] = chr($t276 & 255); $__hbM[$t275 + 1] = chr(($t276 >> 8) & 255); $__hbM[$t275 + 2] = chr(($t276 >> 16) & 255); $__hbM[$t275 + 3] = chr(($t276 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 176) & 0xFFFFFFFF;
}

function f2725($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 16; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 12; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 44; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 36; $t7 = 14; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 32; $t9 = 1106860; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 40; $t11 = ($l4 + 12) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f2689(($l4 + 20) & 0xFFFFFFFF, 1061564, ($l4 + 32) & 0xFFFFFFFF);
$t12 = f2632(($l4 + 20) & 0xFFFFFFFF);
$t13 = f2628($t12, $l0, $l1);
$t14 = f2633($t13, 1108294, 96);
$l3 = $t14;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
}

function f2726($l0, $l1) {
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
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 20; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
f2731(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l2 + 20; if ($t2 + 1 > $__hbN) __oob($t2);
$l5 = ord($__hbM[$t2]);
$t3 = ($l5 !== 254);
if ($t3) { break 1; }
$t4 = $l2 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l0; $t6 = 254; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = $l2 + 21; if ($t9 + 2 > $__hbN) __oob($t9);
$t10 = $l2 + 28; $t11 = (ord($__hbM[$t9]) | (ord($__hbM[$t9 + 1]) << 8)); if ($t10 + 2 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = $l2 + 23; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = $l2 + 30; $t14 = ord($__hbM[$t12]); if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
do {
$t15 = ($l5 === 255);
if ($t15) { break 1; }
$t16 = $l2 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$l6 = unpack('V', $__hbM, $t16)[1];
$t17 = $l2 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$l7 = unpack('V', $__hbM, $t17)[1];
$t18 = $l2 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$l8 = unpack('V', $__hbM, $t18)[1];
$t19 = f2674($l1, 45);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
f2731(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t21 = $l2 + 20; if ($t21 + 1 > $__hbN) __oob($t21);
$l9 = ord($__hbM[$t21]);
$t22 = ($l9 !== 254);
if ($t22) { break 1; }
$t23 = $l2 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$l1 = unpack('V', $__hbM, $t23)[1];
$t24 = $l0; $t25 = 254; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
$t26 = $l0 + 4; $t27 = $l1; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
break 3;
} while (false);
$t28 = $l2 + 21; if ($t28 + 2 > $__hbN) __oob($t28);
$t29 = $l2 + 24; $t30 = (ord($__hbM[$t28]) | (ord($__hbM[$t28 + 1]) << 8)); if ($t29 + 2 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255);
$t31 = $l2 + 23; if ($t31 + 1 > $__hbN) __oob($t31);
$t32 = $l2 + 26; $t33 = ord($__hbM[$t31]); if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = ($l9 === 255);
if ($t34) { break 1; }
$t35 = $l2 + 16; if ($t35 + 4 > $__hbN) __oob($t35);
$l3 = unpack('V', $__hbM, $t35)[1];
$t36 = $l2 + 8; if ($t36 + 4 > $__hbN) __oob($t36);
$l10 = unpack('V', $__hbM, $t36)[1];
$t37 = $l2 + 12; if ($t37 + 4 > $__hbN) __oob($t37);
$l11 = unpack('V', $__hbM, $t37)[1];
f2787($l2, $l8, $l7, $l10, $l11);
$t38 = $l2 + 4; if ($t38 + 4 > $__hbN) __oob($t38);
$l12 = unpack('V', $__hbM, $t38)[1];
$t39 = $l2; if ($t39 + 4 > $__hbN) __oob($t39);
$l13 = unpack('V', $__hbM, $t39)[1];
do {
do {
$t40 = ($l3 < $l6);
if ($t40) { break 1; }
do {
do {
$t41 = $l1 + 52; if ($t41 + 4 > $__hbN) __oob($t41);
$l14 = unpack('V', $__hbM, $t41)[1];
$t42 = $l14 + 8; if ($t42 + 4 > $__hbN) __oob($t42);
$l4 = unpack('V', $__hbM, $t42)[1];
$t43 = $l4 + 16; if ($t43 + 4 > $__hbN) __oob($t43);
$l1 = unpack('V', $__hbM, $t43)[1];
$t44 = ($l1 < 40);
if ($t44) { break 1; }
$l1 = (($l1 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t45 = $l4; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = ($l1 < (unpack('V', $__hbM, $t45)[1]));
if ($t46) { break 1; }
$t47 = $l4 + 16; $t48 = $l1; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
break 2;
} while (false);
$t49 = f2853($l14, 4, 40);
$l1 = $t49;
$t50 = ($l1 === 0);
if ($t50) { break 3; }
} while (false);
$t51 = $l1 + 20; $t52 = $l5; if ($t51 + 1 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255);
$t53 = $l1 + 16; $t54 = $l6; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1 + 12; $t56 = $l7; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 8; $t58 = $l8; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1 + 4; $t60 = $l12; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1; $t62 = $l13; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2 + 28; if ($t63 + 2 > $__hbN) __oob($t63);
$t64 = $l1 + 21; $t65 = (ord($__hbM[$t63]) | (ord($__hbM[$t63 + 1]) << 8)); if ($t64 + 2 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255);
$t66 = $l2 + 30; if ($t66 + 1 > $__hbN) __oob($t66);
$t67 = $l1 + 23; $t68 = ord($__hbM[$t66]); if ($t67 + 1 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255);
$t69 = $l1 + 36; $t70 = $l9; if ($t69 + 1 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255);
$t71 = $l1 + 32; $t72 = $l3; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 28; $t74 = $l11; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l1 + 24; $t76 = $l10; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 24; if ($t77 + 2 > $__hbN) __oob($t77);
$t78 = $l1 + 37; $t79 = (ord($__hbM[$t77]) | (ord($__hbM[$t77 + 1]) << 8)); if ($t78 + 2 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255);
$t80 = $l2 + 26; if ($t80 + 1 > $__hbN) __oob($t80);
$t81 = $l1 + 39; $t82 = ord($__hbM[$t80]); if ($t81 + 1 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255);
$t83 = $l0 + 4; $t84 = $l1; if ($t83 + 4 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255); $__hbM[$t83 + 1] = chr(($t84 >> 8) & 255); $__hbM[$t83 + 2] = chr(($t84 >> 16) & 255); $__hbM[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0; $t86 = 0; if ($t85 + 1 > $__hbN) __oob($t85);
$__hbM[$t85] = chr($t86 & 255);
break 4;
} while (false);
$t87 = f2725($l13, $l12, 1106601, 9);
$l1 = $t87;
$t88 = $l0; $t89 = 254; if ($t88 + 1 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255);
$t90 = $l0 + 4; $t91 = $l1; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
break 3;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t92 = $l1 + 24; $t93 = $l3; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l1 + 20; $t95 = $l4; if ($t94 + 4 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255); $__hbM[$t94 + 1] = chr(($t95 >> 8) & 255); $__hbM[$t94 + 2] = chr(($t95 >> 16) & 255); $__hbM[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 4; $t97 = 0; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0; $t99 = 255; if ($t98 + 1 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

