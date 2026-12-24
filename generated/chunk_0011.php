<?php
namespace AstroValidation;
function f431($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l4 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$l5 = ord($__hbM[$t1]);
$t2 = $l2; if ($t2 + 1 > $__hbN) __oob($t2);
$l6 = ord($__hbM[$t2]);
$t3 = $l4 + 16; $t4 = 1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l7 = ($l2 + $l3) & 0xFFFFFFFF;
$t5 = $l4 + 12; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = $l2; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l1 = 1;
$l8 = 1;
$l9 = $l6;
while (true) {
do {
do {
$t9 = $l1;
if ($t9) { break 1; }
f2805($l4, ($l4 + 8) & 0xFFFFFFFF);
$t10 = $l4 + 1; if ($t10 + 1 > $__hbN) __oob($t10);
$l10 = ord($__hbM[$t10]);
$t11 = $l4; if ($t11 + 1 > $__hbN) __oob($t11);
$l11 = ord($__hbM[$t11]);
break 2;
} while (false);
$t12 = $l4 + 16; $t13 = 0; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l11 = unpack('V', $__hbM, $t14)[1];
$l12 = ($l11 + $l1) & 0xFFFFFFFF;
$t15 = $l4 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$l10 = unpack('V', $__hbM, $t15)[1];
$l13 = ($l10 - $l11) & 0xFFFFFFFF;
$l11 = (int)(($l1 < $l13));
$t16 = $l4 + 8; $t17 = ($l11) ? (($l12 + 1) & 0xFFFFFFFF) : $l10; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = ($l1 >= $l13);
if ($t18) { break 1; }
$t19 = $l12; if ($t19 + 1 > $__hbN) __oob($t19);
$l10 = ord($__hbM[$t19]);
} while (false);
do {
$t20 = (($l11 & 1) === 0);
if ($t20) { break 1; }
$l9 = ((($l9 << (1 & 31)) & 0xFFFFFFFF) + ($l10 & 255)) & 0xFFFFFFFF;
$l8 = ($l8 << (1 & 31)) & 0xFFFFFFFF;
$t21 = $l4 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$l1 = unpack('V', $__hbM, $t21)[1];
continue 2;
} while (false);
break;
}
$l14 = 1;
$t22 = ($l3 === 1);
if ($t22) { break 2; }
$l15 = 0;
$t23 = $l4 + 78; $t24 = 0; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$t25 = $l2 + 1; if ($t25 + 1 > $__hbN) __oob($t25);
$l1 = ord($__hbM[$t25]);
$t26 = $l4 + 64; $t27 = 1; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
do {
do {
$t28 = f1469(($l4 + 79) & 0xFFFFFFFF, $l1);
$t29 = f1469(($l4 + 79) & 0xFFFFFFFF, $l6);
$t30 = (($t28 & 255) < ($t29 & 255));
if ($t30) { break 1; }
$l11 = $l6;
$l6 = $l1;
$l16 = 0;
break 2;
} while (false);
$l14 = 0;
$t31 = $l4 + 64; $t32 = 0; if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
$l16 = 1;
$t33 = $l4 + 78; $t34 = 1; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$l11 = $l1;
} while (false);
$l17 = 2;
$l10 = 255;
$l1 = $l2;
$l12 = 0;
while (true) {
$l18 = $l11;
do {
do {
do {
while (true) {
do {
do {
$t35 = (($l12 & 1) === 0);
if ($t35) { break 1; }
$t36 = ($l10 === 0);
if ($t36) { break 4; }
$t37 = ($l1 === $l7);
if ($t37) { break 4; }
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l13 = $l15;
break 2;
} while (false);
$t38 = ($l10 <= $l17);
if ($t38) { break 3; }
$t39 = ($l17 >= (($l7 - $l1) & 0xFFFFFFFF));
if ($t39) { break 3; }
$l13 = ($l17 + $l15) & 0xFFFFFFFF;
$l1 = ($l1 + $l17) & 0xFFFFFFFF;
$l10 = ($l10 + ($l17 ^ 4294967295)) & 0xFFFFFFFF;
} while (false);
$t40 = $l1; if ($t40 + 1 > $__hbN) __oob($t40);
$l11 = ord($__hbM[$t40]);
$l15 = ($l13 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t41 = f1469(($l4 + 79) & 0xFFFFFFFF, $l11);
$t42 = f1469(($l4 + 79) & 0xFFFFFFFF, $l18);
$t43 = (($t41 & 255) < ($t42 & 255));
if ($t43) { break 3; }
$l17 = 0;
$l12 = 1;
$t44 = (($l11 & 255) === ($l18 & 255));
if ($t44) { continue 1; }
$t45 = f1469(($l4 + 79) & 0xFFFFFFFF, $l11);
$t46 = f1469(($l4 + 79) & 0xFFFFFFFF, $l6);
$t47 = (($t45 & 255) >= ($t46 & 255));
if ($t47) { continue 1; }
$t48 = ($l13 >= 256);
if ($t48) { break 10; }
$t49 = $l4 + 64; $t50 = $l13; if ($t49 + 1 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255);
$l17 = 0;
$l12 = 1;
$l6 = $l11;
$l14 = $l13;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = (($l16 & 255) !== ($l14 & 255));
if ($t51) { break 2; }
f434(1, ($l4 + 78) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF, 0, $l4, 1067632);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t52 = $l4 + 64; $t53 = $l16; if ($t52 + 1 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255);
$t54 = ($l13 >= 256);
if ($t54) { break 6; }
$t55 = $l4 + 78; $t56 = $l13; if ($t55 + 1 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255);
$l17 = 0;
$l12 = 1;
$l6 = $l18;
$l14 = $l16;
$l16 = $l13;
continue 2;
} while (false);
break;
}
do {
$t57 = (($l5 & 1) === 0);
if ($t57) { break 1; }
$l1 = $l16 & 255;
$t58 = ($l3 <= $l1);
if ($t58) { break 7; }
do {
do {
do {
$t59 = (($l2 + $l1) & 0xFFFFFFFF); if ($t59 + 1 > $__hbN) __oob($t59);
$l11 = ord($__hbM[$t59]);
$t60 = f1469(($l4 + 79) & 0xFFFFFFFF, $l11);
$t61 = (($t60 & 255) > 250);
if ($t61) { break 1; }
$l10 = $l14 & 255;
$t62 = ($l3 > $l10);
if ($t62) { break 2; }
f2967($l10, $l3, 1070820);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = $l4 + 64; $t64 = 0; if ($t63 + 4 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255); $__hbM[$t63 + 1] = chr(($t64 >> 8) & 255); $__hbM[$t63 + 2] = chr(($t64 >> 16) & 255); $__hbM[$t63 + 3] = chr(($t64 >> 24) & 255);
break 2;
} while (false);
$t65 = $l4 + 73; $t66 = $l16; if ($t65 + 1 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255);
$t67 = $l4 + 72; $t68 = $l11; if ($t67 + 1 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255);
$t69 = $l4 + 64; $t70 = 15; if ($t69 + 4 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255); $__hbM[$t69 + 1] = chr(($t70 >> 8) & 255); $__hbM[$t69 + 2] = chr(($t70 >> 16) & 255); $__hbM[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = (($l2 + $l10) & 0xFFFFFFFF); if ($t71 + 1 > $__hbN) __oob($t71);
$t72 = $l4 + 68; $t73 = ((((ord($__hbM[$t71])) << (24 & 31)) & 0xFFFFFFFF) | ((($l11 << (16 & 31)) & 0xFFFFFFFF) | (($l10 << (8 & 31)) & 0xFFFFFFFF))) | $l1; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
f435(($l4 + 8) & 0xFFFFFFFF, $l2, $l3, $l9, $l8, ($l4 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
$t74 = $l4 + 64; $t75 = 0; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
f435(($l4 + 8) & 0xFFFFFFFF, $l2, $l3, $l9, $l8, ($l4 + 64) & 0xFFFFFFFF);
break 3;
} while (false);
$t76 = $l4 + 48; $t77 = 4294967296; if ($t76 + 8 > $__hbN) __oob($t76);
__st64($__hbM, $t76, $t77);
$t78 = $l4 + 56; $t79 = 16; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
break 2;
} while (false);
$t80 = $l4 + 52; $t81 = $l8; if ($t80 + 4 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255); $__hbM[$t80 + 1] = chr(($t81 >> 8) & 255); $__hbM[$t80 + 2] = chr(($t81 >> 16) & 255); $__hbM[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l4 + 48; $t83 = $l9; if ($t82 + 4 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255); $__hbM[$t82 + 1] = chr(($t83 >> 8) & 255); $__hbM[$t82 + 2] = chr(($t83 >> 16) & 255); $__hbM[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4 + 8; $t85 = $l6; if ($t84 + 1 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255);
$t86 = $l4 + 56; $t87 = 17; if ($t86 + 4 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255); $__hbM[$t86 + 1] = chr(($t87 >> 8) & 255); $__hbM[$t86 + 2] = chr(($t87 >> 16) & 255); $__hbM[$t86 + 3] = chr(($t87 >> 24) & 255);
} while (false);
$t88 = $l0 + 64; $t89 = $l3; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 60; $t91 = $l2; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 56; $t93 = 0; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
__copy($__hbM, $l0, ($l4 + 8) & 0xFFFFFFFF, 56);
$__hbG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
$t94 = $l4 + 8; $t95 = 2; if ($t94 + 1 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255);
f2990(1068856, 43, ($l4 + 8) & 0xFFFFFFFF, 1068964, 1067664);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t96 = $l4 + 8; $t97 = 2; if ($t96 + 1 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255);
f2990(1068856, 43, ($l4 + 8) & 0xFFFFFFFF, 1068964, 1067648);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l1, $l3, 1067396);
throw new \RuntimeException('wasm trap: unreachable');
}

function f432($l0, $l1) {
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
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l0 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1) { break 1; }
$l0 = 0;
break 2;
} while (false);
$t2 = f2621(($l0 + 16) & 0xFFFFFFFF, $l1);
$l7 = $t2;
$t3 = $l2 + 4; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 12; $t6 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l8 = __mul64(((__shru64($l7, 25)) & 127), 72340172838076673);
$t7 = $l0 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$l4 = $l3 & (($l7 & 0xFFFFFFFF));
$t8 = $l2 + 8; $t9 = ($l2 + 4) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$l5 = 0;
while (true) {
$t11 = (($l1 + $l4) & 0xFFFFFFFF); if ($t11 + 8 > $__hbN) __oob($t11);
$l9 = unpack('P', $__hbM, $t11)[1];
$l7 = $l9 ^ $l8;
$l7 = (($l7 ^ -1) & (__add64($l7, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
$l0 = (int)(($l7 === 0));
$t12 = $l0;
if ($t12) { break 2; }
$l6 = ((((((__ctz64($l7)) & 0xFFFFFFFF)) >> (3 & 31)) + $l4) & 0xFFFFFFFF) & $l3;
$t13 = f433(($l2 + 8) & 0xFFFFFFFF, $l6);
$t14 = $t13;
if ($t14) { break 3; }
$l7 = (__add64($l7, -1)) & $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = ((($l9 & ($l9 << (1 & 63))) & -9187201950435737472) === 0);
if ($t15) { break 2; }
} while (false);
$l0 = ($l0) ? 0 : (((($l0) ? 0 : (($l1 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF);
break 3;
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l4 = (($l4 + $l5) & 0xFFFFFFFF) & $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f433($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (unpack('V', $__hbM, $t1)[1]); if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f694(unpack('V', $__hbM, $t0)[1], ((((unpack('V', $__hbM, $t2)[1]) + (__mul32(((0 - $l1) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
return $t3;
}

function f434($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 12; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f2952($l0, ($l6 + 8) & 0xFFFFFFFF, 1067772, ($l6 + 12) & 0xFFFFFFFF, 1067772, $l3, $l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
}

function f435($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = f1459($l1, $l2);
$l11 = $t0;
f1458(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, 0);
$t1 = $l6 + 28; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = $l6 + 24; if ($t2 + 4 > $__hbN) __oob($t2);
$l8 = unpack('V', $__hbM, $t2)[1];
f1458(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, 1);
$t3 = $l6 + 20; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l6 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l9 = unpack('V', $__hbM, $t4)[1];
$l10 = (int)(($l8 > $l9));
$l8 = ($l10) ? $l8 : $l9;
f1457(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, ($l10) ? $l7 : (unpack('V', $__hbM, $t3)[1]), $l8);
$t5 = $l6 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
$t6 = $l6 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
do {
do {
$t7 = $l5; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = unpack('V', $__hbM, $t7)[1];
if ($t8) { break 1; }
$l5 = 18;
break 2;
} while (false);
$t9 = $l5 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 32; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l5; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 24; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$l5 = 19;
} while (false);
$t15 = $l0 + 44; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 40; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 16; $t20 = $l8; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 8; $t22 = $l11; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l0; $t24 = $l1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 48; $t26 = $l5; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 4; $t28 = $l2; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$__hbG0 = ($l6 + 32) & 0xFFFFFFFF;
}

function f436($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
$t0 = $l0; $t1 = 1; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
}

function f437($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = f438(24);
$l2 = $t0;
$t1 = $l1 + 16; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = $l2 + 16; $t3 = unpack('P', $__hbM, $t1)[1]; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 8; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l1; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l2; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
f439(($l0 + 12) & 0xFFFFFFFF);
$t10 = $l0 + 20; $t11 = 1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 16; $t13 = $l2; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 12; $t15 = 1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
return $l0;
}

function f438($l0) {
$l1 = 0;
do {
$t0 = f1307($l0);
$l1 = $t0;
$t1 = $l1;
if ($t1) { break 1; }
f2941(4, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
}

function f439($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f2809($l0);
f2810($l0);
} while (false);
}

function f440($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 24; $t1 = 8589934592; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
__copy($__hbM, ($l2 + 32) & 0xFFFFFFFF, $l1, 48);
f441(($l2 + 12) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
f439(($l0 + 12) & 0xFFFFFFFF);
$t2 = $l2 + 20; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 20; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 12; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0 + 12; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
return $l0;
}

function f441($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f122(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF, 4, 24);
$t2 = $l2 + 28; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 20; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f499(($l2 + 20) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f442($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 24; $t1 = 8589934592; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
$t2 = $l1; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l2 + 32; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1 + 8; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l2 + 40; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
f443(($l2 + 12) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
f439(($l0 + 12) & 0xFFFFFFFF);
$t8 = $l2 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 20; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 12; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0 + 12; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0;
}

function f443($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f122(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF, 4, 24);
$t2 = $l2 + 28; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 20; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f501(($l2 + 20) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f444($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 8; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 24; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l1; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l2 + 16; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
f445(($l2 + 4) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
f439(($l0 + 12) & 0xFFFFFFFF);
$t6 = $l2 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 20; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 4; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0 + 12; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
}

function f445($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
f504(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
f505(($l2 + 48) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 48; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = ((unpack('V', $__hbM, $t2)[1]) + 1) & 0xFFFFFFFF;
$l3 = ($l3) ? $l3 : 4294967295;
f122($l2, (($l3 > 4)) ? $l3 : 4, 4, 24);
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 24; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l3; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l2 + 40; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l3 + 16; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l2 + 32; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l3 + 8; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l2 + 20; $t15 = 1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 16; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 12; $t19 = $l4; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 8; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l2 + 56; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l1; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l2 + 48; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
f503(($l2 + 12) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
$t26 = $l2 + 20; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = $l0 + 8; $t28 = unpack('V', $__hbM, $t26)[1]; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 12; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l0; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
break 2;
} while (false);
$t32 = $l0 + 8; $t33 = 0; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = 17179869184; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
} while (false);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
}

function f446($l0, $l1, $l2) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 48; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 4294967294);
if ($t1) { break 1; }
$t2 = $l0 + 56; $t3 = 2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 52; $t5 = 1067770; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 48; $t7 = 4294967295; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l0 + 60; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) !== 4294967294);
if ($t9) { break 1; }
$t10 = $l0 + 68; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 64; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 60; $t15 = 4294967295; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
return $l0;
}

function f447($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = f438(88);
$l2 = $t0;
$t1 = $l2 + 84; $t2 = 2; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l2 + 72; $t4 = 4294967294; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 60; $t6 = 4294967294; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 48; $t8 = 4294967294; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 36; $t10 = 4294967294; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 24; $t12 = 4294967294; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 12; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 8; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 4; $t18 = $l0; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2; $t20 = 4294967295; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
return $l2;
}

function f448($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = ($l0 + 12) & 0xFFFFFFFF;
do {
do {
do {
$t0 = $l0 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l4 !== 4294967295);
if ($t1) { break 1; }
$l5 = 0;
$t2 = $l2 + 12; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 4; $t5 = 17179869184; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
break 2;
} while (false);
$t6 = $l0 + 16; if ($t6 + 8 > $__hbN) __oob($t6);
$l6 = unpack('P', $__hbM, $t6)[1];
$t7 = $l2 + 8; $t8 = $l6; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l2 + 4; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$l5 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$t11 = ($l4 === $l5);
if ($t11) { break 1; }
$l4 = ($l6 & 0xFFFFFFFF);
break 2;
} while (false);
f449(($l2 + 4) & 0xFFFFFFFF);
$t12 = $l2 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l4 = unpack('V', $__hbM, $t12)[1];
} while (false);
$l4 = ($l4 + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t13 = $l1; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l4; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l3 + 8; $t17 = ($l5 + 1) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 16; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l1 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 8; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l2 + 4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l3; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f449($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2836(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 4, 24);
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l0, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f450($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l5 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
do {
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$l2 = (($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
f451(($l5 + 48) & 0xFFFFFFFF, $l7, 16, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
$t9 = $l5 + 52; if ($t9 + 4 > $__hbN) __oob($t9);
$l9 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 48; if ($t10 + 4 > $__hbN) __oob($t10);
$l10 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l10 === 0);
if ($t11) { break 4; }
$t12 = $l5 + 60; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l5 + 44; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 40; $t16 = $l8; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 36; $t18 = $l9; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 32; $t20 = $l10; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 24; $t22 = 34359738384; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l5 + 20; $t24 = $l7; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; if ($t25 + 4 > $__hbN) __oob($t25);
$l4 = unpack('V', $__hbM, $t25)[1];
$t26 = $l4; if ($t26 + 8 > $__hbN) __oob($t26);
$l14 = ((unpack('P', $__hbM, $t26)[1]) ^ -1) & -9187201950435737472;
$l11 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
$t27 = ($l6 === 0);
if ($t27) { break 2; }
$l2 = (($l3 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF;
do {
while (true) {
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967168) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 + 8 > $__hbN) __oob($t29);
$l14 = ((unpack('P', $__hbM, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31);
$t30 = f452(($l5 + 16) & 0xFFFFFFFF, $l1, ($l12 + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f453($l11, $l15);
$l7 = $t31;
$l13 = ((__shru64($l15, 25)) & 0xFFFFFFFF);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$l7 = ($l10 + ((($l7 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t36 = $l1; if ($t36 + 4 > $__hbN) __oob($t36);
$l2 = ((((unpack('V', $__hbM, $t36)[1]) - (($l12 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t37 = $l2; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l7; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = (($l2 + 8) & 0xFFFFFFFF); if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l7 + 8; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l1 + 12; if ($t43 + 4 > $__hbN) __oob($t43);
$l3 = unpack('V', $__hbM, $t43)[1];
$t44 = $l5 + 44; $t45 = $l3; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 40; $t47 = ($l8 - $l3) & 0xFFFFFFFF; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
f454($l1, $l11);
f455(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f456($l1, ($l5 + 16) & 0xFFFFFFFF, 1067412, 16);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t48 = $l5 + 4; if ($t48 + 4 > $__hbN) __oob($t48);
$l8 = unpack('V', $__hbM, $t48)[1];
$t49 = $l5; if ($t49 + 4 > $__hbN) __oob($t49);
$l9 = unpack('V', $__hbM, $t49)[1];
} while (false);
$t50 = $l0 + 4; $t51 = $l8; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = $l9; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$__hbG0 = ($l5 + 64) & 0xFFFFFFFF;
}

function f451($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
do {
$t0 = ($l3 < 15);
if ($t0) { break 1; }
$t1 = ($l3 > 536870911);
if ($t1) { break 3; }
$l3 = (1 << (((32 - (__clz32((((__divu((($l3 << (3 & 31)) & 0xFFFFFFFF), 7)) + 4294967295) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = (($l3 < 4)) ? 4 : ((($l3 & 8) + 8) & 0xFFFFFFFF);
} while (false);
f2647(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, 8, $l3, $l4);
$t2 = $l5 + 24; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 20; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
do {
$t4 = $l5 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l2 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2;
if ($t5) { break 1; }
$t6 = $l0 + 8; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = 0; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
break 3;
} while (false);
$t12 = $l5 + 28; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
do {
$l6 = ($l3 + 9) & 0xFFFFFFFF;
$t13 = ($l6 === 0);
if ($t13) { break 1; }
__fill($__hbM, $l2, 255, $l6);
} while (false);
$t14 = $l0 + 12; $t15 = $l1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 8; $t17 = $l4; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 4; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l2; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
f2933(($l5 + 8) & 0xFFFFFFFF, $l4);
$t22 = $l5 + 8; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l0 + 4; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l0; $t26 = 0; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f452($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f507(unpack('V', $__hbM, $t1)[1], ((((unpack('V', $__hbM, $t2)[1]) - (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF);
return $t3;
}

function f453($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 20; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$l4 = $l3 & (($l1 & 0xFFFFFFFF));
$t3 = $l2 + 16; $t4 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$l6 = 8;
while (true) {
$t6 = (($l5 + $l4) & 0xFFFFFFFF); if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l2 + 24; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
f1405(($l2 + 8) & 0xFFFFFFFF, $l0, ($l2 + 24) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t9 = $l2 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ((unpack('V', $__hbM, $t9)[1]) !== 1);
if ($t10) { break 1; }
$t11 = $l2 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = f732($l0, unpack('V', $__hbM, $t11)[1]);
$l0 = $t12;
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
$t13 = $l2 + 20; $t14 = $l6; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l4 = (($l4 + $l6) & 0xFFFFFFFF) & $l3;
$t15 = $l2 + 16; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f454($l0, $l1) {
f2834($l0, $l1, 4);
}

function f455($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
$t0 = $l0 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
f488(($l1 + 4) & 0xFFFFFFFF, unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1], ($l2 + 1) & 0xFFFFFFFF);
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l1 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l1 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f174(((unpack('V', $__hbM, $t4)[1]) - (unpack('V', $__hbM, $t5)[1])) & 0xFFFFFFFF, unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f456($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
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
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = ((unpack('V', $__hbM, $t0)[1]) + 1) & 0xFFFFFFFF;
$l5 = (($l4 >> (3 & 31)) + ((int)((($l4 & 7) !== 0)))) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$l7 = $l6;
while (true) {
do {
$t2 = $l5;
if ($t2) { break 1; }
do {
do {
$t3 = ($l4 < 8);
if ($t3) { break 1; }
$t4 = $l6; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = (($l6 + $l4) & 0xFFFFFFFF); $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
break 2;
} while (false);
$t7 = ($l4 === 0);
if ($t7) { break 1; }
__copy($__hbM, ($l6 + 8) & 0xFFFFFFFF, $l6, $l4);
} while (false);
$t8 = $l2 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
$l5 = 0;
while (true) {
do {
do {
$l7 = $l5;
$t9 = ($l7 === $l4);
if ($t9) { break 1; }
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$t10 = $l0; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
$t11 = (($l6 + $l7) & 0xFFFFFFFF); if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) !== 128);
if ($t12) { continue 3; }
$l9 = ($l6 + (__mul32($l3, ($l7 ^ 4294967295)))) & 0xFFFFFFFF;
while (true) {
global $__hbT;
$t13 = ($__hbT[$l8])($l1, $l0, $l7);
$l14 = $t13;
$t14 = f453($l0, $l14);
$l2 = $t14;
$t15 = $l0 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l6 = unpack('V', $__hbM, $t15)[1];
$l10 = ($l14 & 0xFFFFFFFF);
$l11 = $l6 & $l10;
$t16 = ((((($l7 - $l11) & 0xFFFFFFFF) ^ (($l2 - $l11) & 0xFFFFFFFF)) & $l6) < 8);
if ($t16) { break 3; }
$t17 = $l0; if ($t17 + 4 > $__hbN) __oob($t17);
$l11 = unpack('V', $__hbM, $t17)[1];
$l12 = ($l11 + $l2) & 0xFFFFFFFF;
$t18 = $l12; if ($t18 + 1 > $__hbN) __oob($t18);
$l13 = ord($__hbM[$t18]);
$l10 = $l10 >> (25 & 31);
$t19 = $l12; $t20 = $l10; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l0; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = (((((unpack('V', $__hbM, $t21)[1]) + ((($l2 + 4294967288) & 0xFFFFFFFF) & $l6)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t23 = $l10; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$l6 = ($l11 + (__mul32($l3, ($l2 ^ 4294967295)))) & 0xFFFFFFFF;
do {
$t24 = ($l13 !== 255);
if ($t24) { break 1; }
$t25 = $l0 + 4; if ($t25 + 4 > $__hbN) __oob($t25);
$l2 = unpack('V', $__hbM, $t25)[1];
$t26 = $l0; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = (((unpack('V', $__hbM, $t26)[1]) + $l7) & 0xFFFFFFFF); $t28 = 255; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
$t29 = $l0; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = (((((unpack('V', $__hbM, $t29)[1]) + ($l2 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t31 = 255; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$t32 = ($l3 === 0);
if ($t32) { continue 5; }
__copy($__hbM, $l6, $l9, $l3);
continue 5;
} while (false);
f1404($l9, $l6, $l3);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l0 + 4; if ($t33 + 4 > $__hbN) __oob($t33);
$l7 = unpack('V', $__hbM, $t33)[1];
$t34 = $l0 + 12; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l0 + 8; $t36 = (((($l7 < 8)) ? $l7 : (__mul32(((($l7 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - (unpack('V', $__hbM, $t34)[1])) & 0xFFFFFFFF; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
return;
} while (false);
$t37 = $l0; if ($t37 + 4 > $__hbN) __oob($t37);
$l2 = $l10 >> (25 & 31);
$t38 = (((unpack('V', $__hbM, $t37)[1]) + $l7) & 0xFFFFFFFF); $t39 = $l2; if ($t38 + 1 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255);
$t40 = $l0; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = (((((unpack('V', $__hbM, $t40)[1]) + ($l6 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t42 = $l2; if ($t41 + 1 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l7; if ($t43 + 8 > $__hbN) __oob($t43);
$l14 = unpack('P', $__hbM, $t43)[1];
$t44 = $l7; $t45 = __add64(((__shru64(($l14 ^ -1), 7)) & 72340172838076673), ($l14 | 9187201950435737471)); if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f457($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__hbM, $t0)[1]));
if ($t1) { break 1; }
f450(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f458($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l5 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
do {
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$l2 = (($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
f451(($l5 + 48) & 0xFFFFFFFF, $l7, 12, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
$t9 = $l5 + 52; if ($t9 + 4 > $__hbN) __oob($t9);
$l9 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 48; if ($t10 + 4 > $__hbN) __oob($t10);
$l10 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l10 === 0);
if ($t11) { break 4; }
$t12 = $l5 + 60; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l5 + 44; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 40; $t16 = $l8; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 36; $t18 = $l9; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 32; $t20 = $l10; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 24; $t22 = 34359738380; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l5 + 20; $t24 = $l7; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; if ($t25 + 4 > $__hbN) __oob($t25);
$l4 = unpack('V', $__hbM, $t25)[1];
$t26 = $l4; if ($t26 + 8 > $__hbN) __oob($t26);
$l14 = ((unpack('P', $__hbM, $t26)[1]) ^ -1) & -9187201950435737472;
$l11 = ((($l5 + 20) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
$t27 = ($l6 === 0);
if ($t27) { break 2; }
$l2 = (4294967284 - (__mul32($l3, 12))) & 0xFFFFFFFF;
do {
while (true) {
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967200) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 + 8 > $__hbN) __oob($t29);
$l14 = ((unpack('P', $__hbM, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31);
$t30 = f459(($l5 + 16) & 0xFFFFFFFF, $l1, ($l12 + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f453($l11, $l15);
$l7 = $t31;
$l13 = (($l15 & 0xFFFFFFFF)) >> (25 & 31);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$l7 = ($l10 + (__mul32(($l7 ^ 4294967295), 12))) & 0xFFFFFFFF;
$t36 = $l1; if ($t36 + 4 > $__hbN) __oob($t36);
$l2 = ((((unpack('V', $__hbM, $t36)[1]) + (__mul32($l12, 4294967284))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t37 = $l2 + 8; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = $l7 + 8; $t39 = unpack('V', $__hbM, $t37)[1]; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l7; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l1 + 12; if ($t43 + 4 > $__hbN) __oob($t43);
$l3 = unpack('V', $__hbM, $t43)[1];
$t44 = $l5 + 44; $t45 = $l3; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 40; $t47 = ($l8 - $l3) & 0xFFFFFFFF; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
f454($l1, $l11);
f455(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f456($l1, ($l5 + 16) & 0xFFFFFFFF, 1067456, 12);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t48 = $l5 + 4; if ($t48 + 4 > $__hbN) __oob($t48);
$l8 = unpack('V', $__hbM, $t48)[1];
$t49 = $l5; if ($t49 + 4 > $__hbN) __oob($t49);
$l9 = unpack('V', $__hbM, $t49)[1];
} while (false);
$t50 = $l0 + 4; $t51 = $l8; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = $l9; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$__hbG0 = ($l5 + 64) & 0xFFFFFFFF;
}

function f459($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f2621(unpack('V', $__hbM, $t1)[1], ((((unpack('V', $__hbM, $t2)[1]) + (__mul32(((0 - $l2) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
return $t3;
}

function f460($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__hbM, $t0)[1]));
if ($t1) { break 1; }
f458(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f461($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l5 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
do {
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$l2 = (($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
f451(($l5 + 48) & 0xFFFFFFFF, $l7, 12, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
$t9 = $l5 + 52; if ($t9 + 4 > $__hbN) __oob($t9);
$l9 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 48; if ($t10 + 4 > $__hbN) __oob($t10);
$l10 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l10 === 0);
if ($t11) { break 4; }
$t12 = $l5 + 60; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l5 + 44; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 40; $t16 = $l8; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 36; $t18 = $l9; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 32; $t20 = $l10; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 24; $t22 = 34359738380; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l5 + 20; $t24 = $l7; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; if ($t25 + 4 > $__hbN) __oob($t25);
$l4 = unpack('V', $__hbM, $t25)[1];
$t26 = $l4; if ($t26 + 8 > $__hbN) __oob($t26);
$l14 = ((unpack('P', $__hbM, $t26)[1]) ^ -1) & -9187201950435737472;
$l11 = ((($l5 + 20) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
$t27 = ($l6 === 0);
if ($t27) { break 2; }
$l2 = (4294967284 - (__mul32($l3, 12))) & 0xFFFFFFFF;
do {
while (true) {
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967200) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 + 8 > $__hbN) __oob($t29);
$l14 = ((unpack('P', $__hbM, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31);
$t30 = f459(($l5 + 16) & 0xFFFFFFFF, $l1, ($l12 + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f453($l11, $l15);
$l7 = $t31;
$l13 = (($l15 & 0xFFFFFFFF)) >> (25 & 31);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$l7 = ($l10 + (__mul32(($l7 ^ 4294967295), 12))) & 0xFFFFFFFF;
$t36 = $l1; if ($t36 + 4 > $__hbN) __oob($t36);
$l2 = ((((unpack('V', $__hbM, $t36)[1]) + (__mul32($l12, 4294967284))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t37 = $l2 + 8; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = $l7 + 8; $t39 = unpack('V', $__hbM, $t37)[1]; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l7; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l1 + 12; if ($t43 + 4 > $__hbN) __oob($t43);
$l3 = unpack('V', $__hbM, $t43)[1];
$t44 = $l5 + 44; $t45 = $l3; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 40; $t47 = ($l8 - $l3) & 0xFFFFFFFF; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
f454($l1, $l11);
f455(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f456($l1, ($l5 + 16) & 0xFFFFFFFF, 1067500, 12);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t48 = $l5 + 4; if ($t48 + 4 > $__hbN) __oob($t48);
$l8 = unpack('V', $__hbM, $t48)[1];
$t49 = $l5; if ($t49 + 4 > $__hbN) __oob($t49);
$l9 = unpack('V', $__hbM, $t49)[1];
} while (false);
$t50 = $l0 + 4; $t51 = $l8; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = $l9; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$__hbG0 = ($l5 + 64) & 0xFFFFFFFF;
}

function f462($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__hbM, $t0)[1]));
if ($t1) { break 1; }
f461(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

