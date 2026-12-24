<?php
namespace AstroValidation;
function f2906() {
throw new \RuntimeException('wasm trap: unreachable');
}

function f2907($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = (($l0 + 4294967292) & 0xFFFFFFFF); if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$l4 = $l3 & 4294967288;
$l3 = $l3 & 3;
$t1 = ($l4 < (((($l3) ? 4 : 8) + $l1) & 0xFFFFFFFF));
if ($t1) { break 1; }
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = ($l4 > (($l1 + 39) & 0xFFFFFFFF));
if ($t3) { break 3; }
} while (false);
f2908($l0);
return;
} while (false);
f2953(1141176, 46, 1141224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2953(1141240, 46, 1141288);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2908($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($l0 + 4294967288) & 0xFFFFFFFF;
$t0 = (($l0 + 4294967292) & 0xFFFFFFFF); if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$l0 = $l2 & 4294967288;
$l3 = ($l1 + $l0) & 0xFFFFFFFF;
do {
do {
$t1 = $l2 & 1;
if ($t1) { break 1; }
$t2 = (($l2 & 2) === 0);
if ($t2) { break 2; }
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$l0 = ($l2 + $l0) & 0xFFFFFFFF;
do {
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
$t4 = 0 + 1163760; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l1 !== (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = (((unpack('V', $__hbM, $t6)[1]) & 3) !== 3);
if ($t7) { break 2; }
$t8 = 0 + 1163752; $t9 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l3 + 4; $t12 = (unpack('V', $__hbM, $t10)[1]) & 4294967294; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 4; $t14 = $l0 | 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3; $t16 = $l0; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
return;
} while (false);
f2910($l1, $l2);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t17 = $l3 + 4; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = unpack('V', $__hbM, $t17)[1];
$t18 = $l2 & 2;
if ($t18) { break 1; }
$t19 = 0 + 1163764; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ($l3 === (unpack('V', $__hbM, $t19)[1]));
if ($t20) { break 3; }
$t21 = 0 + 1163760; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ($l3 === (unpack('V', $__hbM, $t21)[1]));
if ($t22) { break 6; }
$l2 = $l2 & 4294967288;
f2910($l3, $l2);
$l0 = ($l2 + $l0) & 0xFFFFFFFF;
$t23 = $l1 + 4; $t24 = $l0 | 1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = (($l1 + $l0) & 0xFFFFFFFF); $t26 = $l0; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = 0 + 1163760; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = ($l1 !== (unpack('V', $__hbM, $t27)[1]));
if ($t28) { break 2; }
$t29 = 0 + 1163752; $t30 = $l0; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
return;
} while (false);
$t31 = $l3 + 4; $t32 = $l2 & 4294967294; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 4; $t34 = $l0 | 1; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = (($l1 + $l0) & 0xFFFFFFFF); $t36 = $l0; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$t37 = ($l0 < 256);
if ($t37) { break 2; }
f2916($l1, $l0);
$l1 = 0;
$t38 = 0 + 1163784; if ($t38 + 4 > $__hbN) __oob($t38);
$l0 = ((unpack('V', $__hbM, $t38)[1]) + 4294967295) & 0xFFFFFFFF;
$t39 = 0 + 1163784; $t40 = $l0; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = ($l0 === 0);
if ($t41) { break 3; }
break 7;
} while (false);
$t42 = 0 + 1163764; $t43 = $l1; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = 0 + 1163756; if ($t44 + 4 > $__hbN) __oob($t44);
$l0 = ((unpack('V', $__hbM, $t44)[1]) + $l0) & 0xFFFFFFFF;
$t45 = 0 + 1163756; $t46 = $l0; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1 + 4; $t48 = $l0 | 1; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
do {
$t49 = 0 + 1163760; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = ($l1 !== (unpack('V', $__hbM, $t49)[1]));
if ($t50) { break 1; }
$t51 = 0 + 1163752; $t52 = 0; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = 0 + 1163760; $t54 = 0; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
} while (false);
$t55 = 0 + 1163776; if ($t55 + 4 > $__hbN) __oob($t55);
$l4 = unpack('V', $__hbM, $t55)[1];
$t56 = ($l0 <= $l4);
if ($t56) { break 6; }
$t57 = 0 + 1163788; if ($t57 + 4 > $__hbN) __oob($t57);
$l1 = unpack('V', $__hbM, $t57)[1];
$t58 = ((((4294967248 - $l1) & 0xFFFFFFFF) & 4294967287) === 3);
if ($t58) { break 6; }
$t59 = 0 + 1163764; if ($t59 + 4 > $__hbN) __oob($t59);
$l0 = unpack('V', $__hbM, $t59)[1];
$t60 = ($l0 === 0);
if ($t60) { break 6; }
$l2 = 0;
$t61 = 0 + 1163756; if ($t61 + 4 > $__hbN) __oob($t61);
$l5 = unpack('V', $__hbM, $t61)[1];
$t62 = ($l5 < 41);
if ($t62) { break 5; }
$t63 = ($l1 === 0);
if ($t63) { break 4; }
$l1 = 1163464;
while (true) {
do {
$t64 = $l1; if ($t64 + 4 > $__hbN) __oob($t64);
$l3 = unpack('V', $__hbM, $t64)[1];
$t65 = ($l3 > $l0);
if ($t65) { break 1; }
$t66 = $l1 + 4; if ($t66 + 4 > $__hbN) __oob($t66);
$t67 = ($l0 < (($l3 + (unpack('V', $__hbM, $t66)[1])) & 0xFFFFFFFF));
if ($t67) { break 7; }
} while (false);
$t68 = $l1 + 8; if ($t68 + 4 > $__hbN) __oob($t68);
$l1 = unpack('V', $__hbM, $t68)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t69 = 0 + 1163744; if ($t69 + 4 > $__hbN) __oob($t69);
$l3 = unpack('V', $__hbM, $t69)[1];
$l2 = (1 << (($l0 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t70 = $l3 & $l2;
if ($t70) { break 1; }
$t71 = 0 + 1163744; $t72 = $l3 | $l2; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$l0 = (($l0 & 248) + 1163480) & 0xFFFFFFFF;
$l3 = $l0;
break 2;
} while (false);
$l0 = $l0 & 248;
$l3 = ($l0 + 1163480) & 0xFFFFFFFF;
$t73 = (($l0 + 1163488) & 0xFFFFFFFF); if ($t73 + 4 > $__hbN) __oob($t73);
$l0 = unpack('V', $__hbM, $t73)[1];
} while (false);
$t74 = $l3 + 8; $t75 = $l1; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0 + 12; $t77 = $l1; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1 + 12; $t79 = $l3; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l1 + 8; $t81 = $l0; if ($t80 + 4 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255); $__hbM[$t80 + 1] = chr(($t81 >> 8) & 255); $__hbM[$t80 + 2] = chr(($t81 >> 16) & 255); $__hbM[$t80 + 3] = chr(($t81 >> 24) & 255);
return;
} while (false);
do {
$t82 = 0 + 1163472; if ($t82 + 4 > $__hbN) __oob($t82);
$l0 = unpack('V', $__hbM, $t82)[1];
$t83 = ($l0 === 0);
if ($t83) { break 1; }
$l1 = 0;
while (true) {
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t84 = $l0 + 8; if ($t84 + 4 > $__hbN) __oob($t84);
$l0 = unpack('V', $__hbM, $t84)[1];
$t85 = $l0;
if ($t85) { continue 1; }
break;
}
} while (false);
$t86 = 0 + 1163792; if ($t86 + 4 > $__hbN) __oob($t86);
$l0 = unpack('V', $__hbM, $t86)[1];
$t87 = 0 + 1163784; $t88 = ($l0) ? ((($l1 > $l0)) ? $l1 : $l0) : 4294967295; if ($t87 + 4 > $__hbN) __oob($t87);
$__hbM[$t87] = chr($t88 & 255); $__hbM[$t87 + 1] = chr(($t88 >> 8) & 255); $__hbM[$t87 + 2] = chr(($t88 >> 16) & 255); $__hbM[$t87 + 3] = chr(($t88 >> 24) & 255);
return;
} while (false);
$t89 = 0 + 1163760; $t90 = $l1; if ($t89 + 4 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255); $__hbM[$t89 + 2] = chr(($t90 >> 16) & 255); $__hbM[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = 0 + 1163752; if ($t91 + 4 > $__hbN) __oob($t91);
$l0 = ((unpack('V', $__hbM, $t91)[1]) + $l0) & 0xFFFFFFFF;
$t92 = 0 + 1163752; $t93 = $l0; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l1 + 4; $t95 = $l0 | 1; if ($t94 + 4 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255); $__hbM[$t94 + 1] = chr(($t95 >> 8) & 255); $__hbM[$t94 + 2] = chr(($t95 >> 16) & 255); $__hbM[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = (($l1 + $l0) & 0xFFFFFFFF); $t97 = $l0; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
return;
} while (false);
f2995(1141304);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t98 = 0 + 1163472; if ($t98 + 4 > $__hbN) __oob($t98);
$l1 = unpack('V', $__hbM, $t98)[1];
$t99 = ($l1 === 0);
if ($t99) { break 1; }
$l2 = 0;
while (true) {
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t100 = $l1 + 8; if ($t100 + 4 > $__hbN) __oob($t100);
$l1 = unpack('V', $__hbM, $t100)[1];
$t101 = $l1;
if ($t101) { continue 1; }
break;
}
} while (false);
$t102 = 0 + 1163792; if ($t102 + 4 > $__hbN) __oob($t102);
$l1 = unpack('V', $__hbM, $t102)[1];
$t103 = 0 + 1163784; $t104 = ($l1) ? ((($l2 > $l1)) ? $l2 : $l1) : 4294967295; if ($t103 + 4 > $__hbN) __oob($t103);
$__hbM[$t103] = chr($t104 & 255); $__hbM[$t103 + 1] = chr(($t104 >> 8) & 255); $__hbM[$t103 + 2] = chr(($t104 >> 16) & 255); $__hbM[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = ($l5 <= $l4);
if ($t105) { break 1; }
$t106 = 0 + 1163776; $t107 = 4294967295; if ($t106 + 4 > $__hbN) __oob($t106);
$__hbM[$t106] = chr($t107 & 255); $__hbM[$t106 + 1] = chr(($t107 >> 8) & 255); $__hbM[$t106 + 2] = chr(($t107 >> 16) & 255); $__hbM[$t106 + 3] = chr(($t107 >> 24) & 255);
return;
} while (false);
}

function f2909($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l4 = ($l0 + 4294967292) & 0xFFFFFFFF;
$t0 = $l4; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$l6 = $l5 & 4294967288;
$l7 = $l5 & 3;
$t1 = ($l6 < (((($l7) ? 4 : 8) + $l1) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l8 = ($l1 + 39) & 0xFFFFFFFF;
do {
$t2 = ($l7 === 0);
if ($t2) { break 1; }
$t3 = ($l6 > $l8);
if ($t3) { break 3; }
} while (false);
do {
$t4 = ($l2 < 9);
if ($t4) { break 1; }
do {
$t5 = f2904($l2, $l3);
$l2 = $t5;
$t6 = $l2;
if ($t6) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$l3 = (($l1 < $l3)) ? $l1 : $l3;
$t7 = ($l3 === 0);
if ($t7) { break 1; }
__copy($__hbM, $l2, $l0, $l3);
} while (false);
$t8 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$l7 = $l3 & 4294967288;
$l3 = $l3 & 3;
$t9 = ($l7 < (((($l3) ? 4 : 8) + $l1) & 0xFFFFFFFF));
if ($t9) { break 4; }
$t10 = ($l3 === 0);
if ($t10) { break 9; }
$t11 = ($l7 > $l8);
if ($t11) { break 5; }
break 9;
} while (false);
$l2 = 0;
$t12 = 0 + 1163788; if ($t12 + 4 > $__hbN) __oob($t12);
$l9 = unpack('V', $__hbM, $t12)[1];
$l1 = ((((4294967248 - $l9) & 0xFFFFFFFF) & 4294967287) + 4294967293) & 0xFFFFFFFF;
$t13 = ($l3 >= ((($l1 < 4294967232)) ? $l1 : 4294967232));
if ($t13) { break 9; }
$l1 = (($l3 < 11)) ? 16 : ((($l3 + 11) & 0xFFFFFFFF) & 4294967288);
$l8 = ($l0 + 4294967288) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t14 = ($l7 === 0);
if ($t14) { break 1; }
$l7 = ($l8 + $l6) & 0xFFFFFFFF;
$t15 = ($l6 >= $l1);
if ($t15) { break 4; }
$t16 = 0 + 1163764; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ($l7 === (unpack('V', $__hbM, $t16)[1]));
if ($t17) { break 5; }
$t18 = 0 + 1163760; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l7 === (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 3; }
$t20 = $l7 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
$l5 = unpack('V', $__hbM, $t20)[1];
$t21 = $l5 & 2;
if ($t21) { break 12; }
$l9 = $l5 & 4294967288;
$l5 = ($l9 + $l6) & 0xFFFFFFFF;
$t22 = ($l5 < $l1);
if ($t22) { break 12; }
f2910($l7, $l9);
$l7 = ($l5 - $l1) & 0xFFFFFFFF;
$t23 = ($l7 < 16);
if ($t23) { break 2; }
$t24 = $l4; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l4; $t26 = ($l1 | ((unpack('V', $__hbM, $t24)[1]) & 1)) | 2; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$l1 = ($l8 + $l1) & 0xFFFFFFFF;
$t27 = $l1 + 4; $t28 = $l7 | 3; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$l5 = ($l8 + $l5) & 0xFFFFFFFF;
$t29 = $l5 + 4; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l5 + 4; $t31 = (unpack('V', $__hbM, $t29)[1]) | 1; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
f2911($l1, $l7);
break 11;
} while (false);
$t32 = ($l1 < 256);
if ($t32) { break 11; }
$t33 = ($l6 <= $l1);
if ($t33) { break 11; }
$t34 = ($l8 === 0);
if ($t34) { break 11; }
$t35 = ((($l6 - $l1) & 0xFFFFFFFF) > (($l9 << (1 & 31)) & 0xFFFFFFFF));
if ($t35) { break 11; }
$s0 = $l0;
return $s0;
} while (false);
$t36 = $l4; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l4; $t38 = ($l5 | ((unpack('V', $__hbM, $t36)[1]) & 1)) | 2; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$l1 = ($l8 + $l5) & 0xFFFFFFFF;
$t39 = $l1 + 4; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l1 + 4; $t41 = (unpack('V', $__hbM, $t39)[1]) | 1; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
break 9;
} while (false);
$t42 = 0 + 1163752; if ($t42 + 4 > $__hbN) __oob($t42);
$l7 = ((unpack('V', $__hbM, $t42)[1]) + $l6) & 0xFFFFFFFF;
$t43 = ($l7 < $l1);
if ($t43) { break 9; }
do {
do {
$l6 = ($l7 - $l1) & 0xFFFFFFFF;
$t44 = ($l6 > 15);
if ($t44) { break 1; }
$t45 = $l4; $t46 = (($l5 & 1) | $l7) | 2; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$l1 = ($l8 + $l7) & 0xFFFFFFFF;
$t47 = $l1 + 4; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = $l1 + 4; $t49 = (unpack('V', $__hbM, $t47)[1]) | 1; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$l6 = 0;
$l1 = 0;
break 2;
} while (false);
$t50 = $l4; $t51 = ($l1 | ($l5 & 1)) | 2; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$l1 = ($l8 + $l1) & 0xFFFFFFFF;
$t52 = $l1 + 4; $t53 = $l6 | 1; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$l7 = ($l8 + $l7) & 0xFFFFFFFF;
$t54 = $l7; $t55 = $l6; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l7 + 4; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = $l7 + 4; $t58 = (unpack('V', $__hbM, $t56)[1]) & 4294967294; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
} while (false);
$t59 = 0 + 1163760; $t60 = $l1; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = 0 + 1163752; $t62 = $l6; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
break 8;
} while (false);
$l6 = ($l6 - $l1) & 0xFFFFFFFF;
$t63 = ($l6 <= 15);
if ($t63) { break 7; }
$t64 = $l4; $t65 = ($l1 | ($l5 & 1)) | 2; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$l1 = ($l8 + $l1) & 0xFFFFFFFF;
$t66 = $l1 + 4; $t67 = $l6 | 3; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l7 + 4; if ($t68 + 4 > $__hbN) __oob($t68);
$t69 = $l7 + 4; $t70 = (unpack('V', $__hbM, $t68)[1]) | 1; if ($t69 + 4 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255); $__hbM[$t69 + 1] = chr(($t70 >> 8) & 255); $__hbM[$t69 + 2] = chr(($t70 >> 16) & 255); $__hbM[$t69 + 3] = chr(($t70 >> 24) & 255);
f2911($l1, $l6);
break 7;
} while (false);
$t71 = 0 + 1163756; if ($t71 + 4 > $__hbN) __oob($t71);
$l7 = ((unpack('V', $__hbM, $t71)[1]) + $l6) & 0xFFFFFFFF;
$t72 = ($l7 > $l1);
if ($t72) { break 5; }
break 7;
} while (false);
f2953(1141176, 46, 1141224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2953(1141240, 46, 1141288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2953(1141176, 46, 1141224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2953(1141240, 46, 1141288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t73 = $l4; $t74 = ($l1 | ($l5 & 1)) | 2; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$l5 = ($l8 + $l1) & 0xFFFFFFFF;
$l1 = ($l7 - $l1) & 0xFFFFFFFF;
$t75 = $l5 + 4; $t76 = $l1 | 1; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = 0 + 1163756; $t78 = $l1; if ($t77 + 4 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255); $__hbM[$t77 + 1] = chr(($t78 >> 8) & 255); $__hbM[$t77 + 2] = chr(($t78 >> 16) & 255); $__hbM[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = 0 + 1163764; $t80 = $l5; if ($t79 + 4 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255); $__hbM[$t79 + 2] = chr(($t80 >> 16) & 255); $__hbM[$t79 + 3] = chr(($t80 >> 24) & 255);
} while (false);
$t81 = ($l8 === 0);
if ($t81) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
$t82 = f2905($l3);
$l1 = $t82;
$t83 = ($l1 === 0);
if ($t83) { break 2; }
do {
$t84 = $l4; if ($t84 + 4 > $__hbN) __oob($t84);
$l2 = unpack('V', $__hbM, $t84)[1];
$l2 = ((($l2 & 3) ? 4294967292 : 4294967288) + ($l2 & 4294967288)) & 0xFFFFFFFF;
$l3 = (($l2 < $l3)) ? $l2 : $l3;
$t85 = $l3;
if ($t85) { break 1; }
$l2 = $l1;
break 2;
} while (false);
__copy($__hbM, $l1, $l0, $l3);
$l2 = $l1;
} while (false);
f2908($l0);
} while (false);
return $l2;
}

function f2910($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l0 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
do {
$t1 = ($l1 < 256);
if ($t1) { break 1; }
$t2 = $l0 + 24; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
do {
do {
do {
$t3 = ($l2 !== $l0);
if ($t3) { break 1; }
$t4 = $l0 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l2 = unpack('V', $__hbM, $t4)[1];
$t5 = (($l0 + (($l2) ? 20 : 16)) & 0xFFFFFFFF); if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1;
if ($t6) { break 2; }
$l2 = 0;
break 3;
} while (false);
$t7 = $l0 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = $l1 + 12; $t9 = $l2; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 8; $t11 = $l1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
$l4 = ($l2) ? (($l0 + 20) & 0xFFFFFFFF) : (($l0 + 16) & 0xFFFFFFFF);
while (true) {
$l5 = $l4;
$l2 = $l1;
$t12 = $l2 + 20; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$l4 = ($l1) ? (($l2 + 20) & 0xFFFFFFFF) : (($l2 + 16) & 0xFFFFFFFF);
$t13 = (($l2 + (($l1) ? 20 : 16)) & 0xFFFFFFFF); if ($t13 + 4 > $__hbN) __oob($t13);
$l1 = unpack('V', $__hbM, $t13)[1];
$t14 = $l1;
if ($t14) { continue 1; }
break;
}
$t15 = $l5; $t16 = 0; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
$t17 = ($l3 === 0);
if ($t17) { break 3; }
do {
do {
$t18 = $l0 + 28; if ($t18 + 4 > $__hbN) __oob($t18);
$l1 = ((((unpack('V', $__hbM, $t18)[1]) << (2 & 31)) & 0xFFFFFFFF) + 1163336) & 0xFFFFFFFF;
$t19 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ($l0 === (unpack('V', $__hbM, $t19)[1]));
if ($t20) { break 1; }
$t21 = $l3 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ((unpack('V', $__hbM, $t21)[1]) === $l0);
if ($t22) { break 2; }
$t23 = $l3 + 20; $t24 = $l2; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2;
if ($t25) { break 4; }
break 5;
} while (false);
$t26 = $l1; $t27 = $l2; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = ($l2 === 0);
if ($t28) { break 5; }
break 3;
} while (false);
$t29 = $l3 + 16; $t30 = $l2; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2;
if ($t31) { break 2; }
break 3;
} while (false);
do {
$t32 = $l0 + 8; if ($t32 + 4 > $__hbN) __oob($t32);
$l4 = unpack('V', $__hbM, $t32)[1];
$t33 = ($l2 === $l4);
if ($t33) { break 1; }
$t34 = $l4 + 12; $t35 = $l2; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 8; $t37 = $l4; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
return;
} while (false);
$t38 = 0 + 1163744; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = 0 + 1163744; $t40 = (unpack('V', $__hbM, $t38)[1]) & (__rotl32(4294967294, ($l1 >> (3 & 31)))); if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
return;
} while (false);
$t41 = $l2 + 24; $t42 = $l3; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
do {
$t43 = $l0 + 16; if ($t43 + 4 > $__hbN) __oob($t43);
$l1 = unpack('V', $__hbM, $t43)[1];
$t44 = ($l1 === 0);
if ($t44) { break 1; }
$t45 = $l2 + 16; $t46 = $l1; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1 + 24; $t48 = $l2; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
} while (false);
$t49 = $l0 + 20; if ($t49 + 4 > $__hbN) __oob($t49);
$l1 = unpack('V', $__hbM, $t49)[1];
$t50 = ($l1 === 0);
if ($t50) { break 1; }
$t51 = $l2 + 20; $t52 = $l1; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1 + 24; $t54 = $l2; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
return;
} while (false);
return;
} while (false);
$t55 = 0 + 1163748; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = $l0 + 28; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = 0 + 1163748; $t58 = (unpack('V', $__hbM, $t55)[1]) & (__rotl32(4294967294, (unpack('V', $__hbM, $t56)[1]))); if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
}

function f2911($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l2 = ($l0 + $l1) & 0xFFFFFFFF;
do {
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 & 1;
if ($t1) { break 1; }
$t2 = (($l3 & 2) === 0);
if ($t2) { break 2; }
$t3 = $l0; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$l1 = ($l3 + $l1) & 0xFFFFFFFF;
do {
$l0 = ($l0 - $l3) & 0xFFFFFFFF;
$t4 = 0 + 1163760; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 !== (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l2 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = (((unpack('V', $__hbM, $t6)[1]) & 3) !== 3);
if ($t7) { break 2; }
$t8 = 0 + 1163752; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l2 + 4; $t12 = (unpack('V', $__hbM, $t10)[1]) & 4294967294; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l1 | 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
return;
} while (false);
f2910($l0, $l3);
} while (false);
do {
do {
do {
$t17 = $l2 + 4; if ($t17 + 4 > $__hbN) __oob($t17);
$l3 = unpack('V', $__hbM, $t17)[1];
$t18 = $l3 & 2;
if ($t18) { break 1; }
$t19 = 0 + 1163764; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ($l2 === (unpack('V', $__hbM, $t19)[1]));
if ($t20) { break 3; }
$t21 = 0 + 1163760; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ($l2 === (unpack('V', $__hbM, $t21)[1]));
if ($t22) { break 5; }
$l3 = $l3 & 4294967288;
f2910($l2, $l3);
$l1 = ($l3 + $l1) & 0xFFFFFFFF;
$t23 = $l0 + 4; $t24 = $l1 | 1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = (($l0 + $l1) & 0xFFFFFFFF); $t26 = $l1; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = 0 + 1163760; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = ($l0 !== (unpack('V', $__hbM, $t27)[1]));
if ($t28) { break 2; }
$t29 = 0 + 1163752; $t30 = $l1; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
return;
} while (false);
$t31 = $l2 + 4; $t32 = $l3 & 4294967294; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 4; $t34 = $l1 | 1; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = (($l0 + $l1) & 0xFFFFFFFF); $t36 = $l1; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
do {
$t37 = ($l1 < 256);
if ($t37) { break 1; }
f2916($l0, $l1);
return;
} while (false);
do {
do {
$t38 = 0 + 1163744; if ($t38 + 4 > $__hbN) __oob($t38);
$l2 = unpack('V', $__hbM, $t38)[1];
$l3 = (1 << (($l1 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t39 = $l2 & $l3;
if ($t39) { break 1; }
$t40 = 0 + 1163744; $t41 = $l2 | $l3; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = (($l1 & 248) + 1163480) & 0xFFFFFFFF;
$l2 = $l1;
break 2;
} while (false);
$l1 = $l1 & 248;
$l2 = ($l1 + 1163480) & 0xFFFFFFFF;
$t42 = (($l1 + 1163488) & 0xFFFFFFFF); if ($t42 + 4 > $__hbN) __oob($t42);
$l1 = unpack('V', $__hbM, $t42)[1];
} while (false);
$t43 = $l2 + 8; $t44 = $l0; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 12; $t46 = $l0; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0 + 12; $t48 = $l2; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 8; $t50 = $l1; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
return;
} while (false);
$t51 = 0 + 1163764; $t52 = $l0; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = 0 + 1163756; if ($t53 + 4 > $__hbN) __oob($t53);
$l1 = ((unpack('V', $__hbM, $t53)[1]) + $l1) & 0xFFFFFFFF;
$t54 = 0 + 1163756; $t55 = $l1; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0 + 4; $t57 = $l1 | 1; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = 0 + 1163760; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = ($l0 !== (unpack('V', $__hbM, $t58)[1]));
if ($t59) { break 1; }
$t60 = 0 + 1163752; $t61 = 0; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = 0 + 1163760; $t63 = 0; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
} while (false);
return;
} while (false);
$t64 = 0 + 1163760; $t65 = $l0; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = 0 + 1163752; if ($t66 + 4 > $__hbN) __oob($t66);
$l1 = ((unpack('V', $__hbM, $t66)[1]) + $l1) & 0xFFFFFFFF;
$t67 = 0 + 1163752; $t68 = $l1; if ($t67 + 4 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255); $__hbM[$t67 + 1] = chr(($t68 >> 8) & 255); $__hbM[$t67 + 2] = chr(($t68 >> 16) & 255); $__hbM[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 4; $t70 = $l1 | 1; if ($t69 + 4 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255); $__hbM[$t69 + 1] = chr(($t70 >> 8) & 255); $__hbM[$t69 + 2] = chr(($t70 >> 16) & 255); $__hbM[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = (($l0 + $l1) & 0xFFFFFFFF); $t72 = $l1; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
}

function f2912($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
$t1 = $l1 + 12; $t2 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 4; $t4 = $l2; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
f2896(($l1 + 4) & 0xFFFFFFFF);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2913($l0, $l1) {
global $__hbM, $__hbN;
do {
do {
$t0 = ($l1 < 9);
if ($t0) { break 1; }
$t1 = f2904($l1, $l0);
$l1 = $t1;
break 2;
} while (false);
$t2 = f2905($l0);
$l1 = $t2;
} while (false);
do {
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$t4 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = (((ord($__hbM[$t4])) & 3) === 0);
if ($t5) { break 1; }
$t6 = ($l0 === 0);
if ($t6) { break 1; }
__fill($__hbM, $l1, 0, $l0);
} while (false);
return $l1;
}

function f2914($l0, $l1) {
f2915($l1, $l0);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2915($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 12; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 8; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f2894(($l2 + 8) & 0xFFFFFFFF);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2916($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
$l3 = $l1 >> (8 & 31);
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l2 = 31;
$t1 = ($l1 >= 16777216);
if ($t1) { break 1; }
$l2 = __clz32($l3);
$l2 = ((($l1 >> (((38 - $l2) & 0xFFFFFFFF) & 31)) & 1) | (($l2 << (1 & 31)) & 0xFFFFFFFF)) ^ 62;
} while (false);
$t2 = $l0 + 16; $t3 = 0; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0 + 28; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$l3 = ((($l2 << (2 & 31)) & 0xFFFFFFFF) + 1163336) & 0xFFFFFFFF;
do {
$t6 = 0 + 1163748; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = (1 << ($l2 & 31)) & 0xFFFFFFFF;
$t7 = (unpack('V', $__hbM, $t6)[1]) & $l4;
if ($t7) { break 1; }
$t8 = $l3; $t9 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 24; $t11 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 12; $t13 = $l0; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 8; $t15 = $l0; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = 0 + 1163748; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = 0 + 1163748; $t18 = (unpack('V', $__hbM, $t16)[1]) | $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
return;
} while (false);
do {
do {
do {
$t19 = $l3; if ($t19 + 4 > $__hbN) __oob($t19);
$l4 = unpack('V', $__hbM, $t19)[1];
$t20 = $l4 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = (((unpack('V', $__hbM, $t20)[1]) & 4294967288) !== $l1);
if ($t21) { break 1; }
$l2 = $l4;
break 2;
} while (false);
$l3 = ($l1 << (((($l2 === 31)) ? 0 : ((25 - ($l2 >> (1 & 31))) & 0xFFFFFFFF)) & 31)) & 0xFFFFFFFF;
while (true) {
$l5 = ($l4 + (($l3 >> (29 & 31)) & 4)) & 0xFFFFFFFF;
$t22 = $l5 + 16; if ($t22 + 4 > $__hbN) __oob($t22);
$l2 = unpack('V', $__hbM, $t22)[1];
$t23 = ($l2 === 0);
if ($t23) { break 3; }
$l3 = ($l3 << (1 & 31)) & 0xFFFFFFFF;
$l4 = $l2;
$t24 = $l2 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = (((unpack('V', $__hbM, $t24)[1]) & 4294967288) !== $l1);
if ($t25) { continue 1; }
break;
}
} while (false);
$t26 = $l2 + 8; if ($t26 + 4 > $__hbN) __oob($t26);
$l3 = unpack('V', $__hbM, $t26)[1];
$t27 = $l3 + 12; $t28 = $l0; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 8; $t30 = $l0; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 24; $t32 = 0; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 12; $t34 = $l2; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 8; $t36 = $l3; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
return;
} while (false);
$t37 = (($l5 + 16) & 0xFFFFFFFF); $t38 = $l0; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0 + 24; $t40 = $l4; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 12; $t42 = $l0; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 8; $t44 = $l0; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
}

function f2917($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l1 = 0;
$t0 = 0 + 1163824; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = 0 + 1163824; $t2 = ($l2 + 1) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = (__s32($l2) < __s32(0));
if ($t3) { break 1; }
$l1 = 1;
$t4 = 0 + 1163804; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ord($__hbM[$t4]);
if ($t5) { break 1; }
$t6 = 0 + 1163804; $t7 = $l0; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = 0 + 1163800; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = 0 + 1163800; $t10 = ((unpack('V', $__hbM, $t8)[1]) + 1) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$l1 = 2;
} while (false);
return $l1;
}

function f2918($l0, $l1) {
global $__hbM, $__hbN;
$t0 = 0 + 1141168; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l0 + 8; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = 0 + 1141160; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
}

function f2919($l0, $l1) {
global $__hbM, $__hbN;
$t0 = 0 + 1141152; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l0 + 8; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = 0 + 1141144; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
}

function f2920($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f2980($l1, unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
$s0 = $t4;
return $s0;
} while (false);
$t5 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = (unpack('V', $__hbM, $t7)[1]); if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = unpack('V', $__hbM, $t8)[1];
$t9 = $l0; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = f2956(unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1]);
return $t11;
}

function f2921($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 4; $t1 = 1141364; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f2922($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
f142();
do {
$t2 = f138(8, 4);
$l1 = $t2;
$t3 = $l1;
if ($t3) { break 1; }
f2941(4, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l1 + 4; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = 1141364; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
}

function f2923($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = f2980($l1, unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1]);
return $t2;
}

function f2924($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = ($l1 >= 128);
if ($t1) { break 1; }
$l3 = 1;
break 2;
} while (false);
do {
$t2 = ($l1 >= 2048);
if ($t2) { break 1; }
$l3 = 2;
break 2;
} while (false);
$l3 = (($l1 < 65536)) ? 3 : 4;
} while (false);
do {
$t3 = $l0; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 <= (((unpack('V', $__hbM, $t3)[1]) - $l2) & 0xFFFFFFFF));
if ($t4) { break 1; }
f2898($l0, $l2, $l3, 1, 1);
} while (false);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF;
do {
do {
$t6 = ($l1 < 128);
if ($t6) { break 1; }
$l5 = ($l1 & 63) | 4294967168;
$l6 = $l1 >> (6 & 31);
do {
$t7 = ($l1 >= 2048);
if ($t7) { break 1; }
$t8 = $l4 + 1; $t9 = $l5; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
$t10 = $l4; $t11 = $l6 | 192; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
break 3;
} while (false);
$l7 = $l1 >> (12 & 31);
$l6 = ($l6 & 63) | 4294967168;
do {
$t12 = ($l1 > 65535);
if ($t12) { break 1; }
$t13 = $l4 + 2; $t14 = $l5; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l4 + 1; $t16 = $l6; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l4; $t18 = $l7 | 224; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
break 3;
} while (false);
$t19 = $l4 + 3; $t20 = $l5; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l4 + 2; $t22 = $l6; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l4 + 1; $t24 = ($l7 & 63) | 4294967168; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$t25 = $l4; $t26 = ($l1 >> (18 & 31)) | 4294967280; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
break 2;
} while (false);
$t27 = $l4; $t28 = $l1; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
} while (false);
$t29 = $l0 + 8; $t30 = ($l3 + $l2) & 0xFFFFFFFF; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
return 0;
}

function f2925($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 <= (((unpack('V', $__hbM, $t0)[1]) - $l3) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2898($l0, $l3, $l2, 1, 1);
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
break 2;
} while (false);
$t4 = ($l2 === 0);
if ($t4) { break 2; }
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
__copy($__hbM, ((unpack('V', $__hbM, $t6)[1]) + $l3) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t7 = $l0 + 8; $t8 = ($l3 + $l2) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
return 0;
}

function f2926($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 28; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 20; $t6 = 4294967296; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l3 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = f2956(($l2 + 20) & 0xFFFFFFFF, 1141064, unpack('V', $__hbM, $t8)[1], unpack('V', $__hbM, $t9)[1]);
$t11 = $l2 + 28; if ($t11 + 4 > $__hbN) __oob($t11);
$l3 = unpack('V', $__hbM, $t11)[1];
$t12 = $l2 + 16; $t13 = $l3; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 20; if ($t14 + 8 > $__hbN) __oob($t14);
$l4 = unpack('P', $__hbM, $t14)[1];
$t15 = $l2 + 8; $t16 = $l4; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l1 + 8; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1; $t20 = $l4; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
} while (false);
$t21 = $l0 + 4; $t22 = 1141380; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = $l1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2927($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 24; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 16; $t6 = 4294967296; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l3 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = f2956(($l2 + 16) & 0xFFFFFFFF, 1141064, unpack('V', $__hbM, $t8)[1], unpack('V', $__hbM, $t9)[1]);
$t11 = $l2 + 24; if ($t11 + 4 > $__hbN) __oob($t11);
$l3 = unpack('V', $__hbM, $t11)[1];
$t12 = $l2 + 8; $t13 = $l3; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 16; if ($t14 + 8 > $__hbN) __oob($t14);
$l4 = unpack('P', $__hbM, $t14)[1];
$t15 = $l2; $t16 = $l4; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l1 + 8; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1; $t20 = $l4; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
} while (false);
$t21 = $l1 + 8; if ($t21 + 4 > $__hbN) __oob($t21);
$l3 = unpack('V', $__hbM, $t21)[1];
$t22 = $l1 + 8; $t23 = 0; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; if ($t24 + 8 > $__hbN) __oob($t24);
$l4 = unpack('P', $__hbM, $t24)[1];
$t25 = $l1; $t26 = 4294967296; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l2 + 24; $t28 = $l3; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 16; $t30 = $l4; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
f142();
do {
$t31 = f138(12, 4);
$l1 = $t31;
$t32 = $l1;
if ($t32) { break 1; }
f2941(4, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l2 + 24; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l1 + 8; $t35 = unpack('V', $__hbM, $t33)[1]; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 16; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l1; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
$t39 = $l0 + 4; $t40 = 1141380; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0; $t42 = $l1; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2928($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
}

function f2929($l0, $l1, $l2) {
$t0 = f2956($l0, 1141064, $l1, $l2);
return $t0;
}

function f2930($l0, $l1) {
f2906();
throw new \RuntimeException('wasm trap: unreachable');
}

function f2931($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = 0 + 1163829; if ($t1 + 1 > $__hbN) __oob($t1);
$l3 = ord($__hbM[$t1]);
$t2 = 0 + 1163829; $t3 = 1; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
$l4 = 1163840;
$t4 = (1179648 <= 1163840);
if ($t4) { break 1; }
$t5 = ($l2 > ((1179648 - 1163840) & 0xFFFFFFFF));
if ($t5) { break 1; }
$t6 = $l3 & 255;
if ($t6) { break 1; }
$l2 = (1179648 - 1163840) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = 0;
do {
$l2 = (($l2 >> (16 & 31)) + ((int)((($l2 & 65535) !== 0)))) & 0xFFFFFFFF;
$t7 = __grow($__hbM, $l2);
$l3 = $t7;
$t8 = ($l3 !== 4294967295);
if ($t8) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = ($l2 << (16 & 31)) & 0xFFFFFFFF;
$l4 = ($l3 << (16 & 31)) & 0xFFFFFFFF;
$l2 = (($l4 === ((0 - $l2) & 0xFFFFFFFF))) ? (($l2 + 4294967280) & 0xFFFFFFFF) : $l2;
} while (false);
$t9 = $l0 + 8; $t10 = 0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
}

function f2932($l0, $l1, $l2, $l3) {
$l4 = 0;
$l4 = 0;
do {
$t0 = ($l1 < $l3);
if ($t0) { break 1; }
$t1 = f3023($l2, $l0, $l3);
$l4 = (int)(($t1 === 0));
} while (false);
return $l4;
}

function f2933($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
f2957(1141452, 57, 1141480);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
}

function f2934($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
f2941($l2, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l3; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f2935($l0) {
global $__hbM, $__hbN;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
return (((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF) >> (2 & 31);
}

function f2936($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 >= $l2);
if ($t0) { break 1; }
f2937(0, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2;
$l2 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$l2 = (($l2 > 8)) ? $l2 : 8;
f2938(($l3 + 4) & 0xFFFFFFFF, $t3, unpack('V', $__hbM, $t2)[1], $l2);
do {
$t4 = $l3 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l3 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l3 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
f2937(unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l3 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = $l0; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f2937($l0, $l1) {
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
f2941($l0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2943();
throw new \RuntimeException('wasm trap: unreachable');
}

function f2938($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
do {
do {
$t0 = (__s32($l3) >= __s32(0));
if ($t0) { break 1; }
$l1 = 1;
$l2 = 4;
$l3 = 0;
break 2;
} while (false);
do {
do {
do {
do {
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = f140($l2, $l1, 1, $l3);
$l1 = $t2;
break 2;
} while (false);
do {
$t3 = $l3;
if ($t3) { break 1; }
$l1 = 1;
break 3;
} while (false);
f142();
$t4 = f138($l3, 1);
$l1 = $t4;
} while (false);
$t5 = $l1;
if ($t5) { break 1; }
$l1 = 1;
$t6 = $l0 + 4; $t7 = 1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = $l0 + 4; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 0;
} while (false);
$l2 = 8;
} while (false);
$t10 = (($l0 + $l2) & 0xFFFFFFFF); $t11 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
}

