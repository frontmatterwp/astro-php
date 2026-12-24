<?php
namespace AstroValidation;
function f1230($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
f337($l1);
$t1 = $l1 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = f963($l1);
$l4 = $t2;
$t3 = $l0 + 20; $t4 = 4294967295; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 16; $t6 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 12; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 8; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 548; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l0 + 4; $t15 = unpack('V', $__hbM, $t13)[1]; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
}

function f1231($l0, $l1) {
$t0 = f509(1078745, 4, 1078749, 97);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1232($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l9 = unpack('P', $__hbM, $t0)[1];
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$l6 = ((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF);
$t2 = f353($l6);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = (($l2 & 255) === 3);
if ($t4) { break 2; }
break 3;
} while (false);
$l7 = ($l5 + 20) & 0xFFFFFFFF;
$t5 = $l1 + 553; if ($t5 + 1 > $__hbN) __oob($t5);
$l8 = ord($__hbM[$t5]);
do {
$t6 = (($l2 & 255) !== 4);
if ($t6) { break 1; }
$l8 = ((($l4) ? 2 : 0) | (($l3) ? 4 : 0)) | ($l8 & 4294967289);
} while (false);
f836($l1, $l6, $l8);
f863(($l5 + 12) & 0xFFFFFFFF, $l1, 4);
$t7 = $l0 + 20; $t8 = 4294967295; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l5 + 12; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l7; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l7 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l0 + 16; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
break 3;
} while (false);
do {
$t18 = (($l6 & 255) !== 110);
if ($t18) { break 1; }
$t19 = f1374(($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t19);
break 2;
} while (false);
$t20 = f892($l6);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
f781($l1, 4);
} while (false);
$t22 = $l0 + 8; $t23 = 0; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f1233($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__hbM, $__hbN;
global $__hbG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l8 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l8;
$l9 = 0;
$t0 = $l0 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l10 = ord($__hbM[$t0]);
$t1 = $l0 + 553; $t2 = ((($l3) ? 5 : 1) | (($l4) ? 2 : 0)) | ($l10 & 248); if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
f977(($l8 + 8) & 0xFFFFFFFF, $l0);
$t3 = $l8 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l11 = unpack('V', $__hbM, $t3)[1];
f980(($l8 + 16) & 0xFFFFFFFF, $l0, $l5, $l6);
$t4 = $l8 + 44; if ($t4 + 4 > $__hbN) __oob($t4);
$l12 = unpack('V', $__hbM, $t4)[1];
$l13 = 0;
do {
$t5 = $l0 + 552; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) !== 1);
if ($t6) { break 1; }
$t7 = f982($l0);
$l13 = $t7;
} while (false);
do {
do {
$t8 = (($l5 & 255) === 4);
if ($t8) { break 1; }
$t9 = $l0 + 296; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = (((ord($__hbM[$t9])) & 255) !== 109);
if ($t10) { break 2; }
} while (false);
$t11 = f974($l0);
$l9 = $t11;
} while (false);
$t12 = $l0 + 553; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = $l0 + 553; $t14 = ((ord($__hbM[$t12])) & 248) | ($l10 & 7); if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$l5 = $l5 & 255;
$l14 = 2;
do {
do {
do {
do {
do {
do {
$t15 = $l9;
if ($t15) { break 1; }
$t16 = $l0 + 552; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = ((((int)(($l5 !== 2))) & (ord($__hbM[$t16]))) === 0);
if ($t17) { break 2; }
} while (false);
$l6 = 1;
do {
$l5 = (1 << ($l5 & 31)) & 0xFFFFFFFF;
$t18 = $l5 & 23;
if ($t18) { break 1; }
$t19 = (($l5 & 40) === 0);
if ($t19) { break 3; }
$l6 = 0;
$t20 = $l9;
if ($t20) { break 4; }
break 3;
} while (false);
$t21 = $l9;
if ($t21) { break 3; }
$l14 = 3;
break 2;
} while (false);
$t22 = $l0 + 548; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = f1373($l1, unpack('V', $__hbM, $t22)[1]);
$t24 = f266($l0, $t23);
$l0 = $t24;
break 3;
} while (false);
f807($l0);
$l6 = $l14;
} while (false);
$t25 = $l7 + 16; if ($t25 + 2 > $__hbN) __oob($t25);
$l14 = (ord($__hbM[$t25]) | (ord($__hbM[$t25 + 1]) << 8));
do {
$t26 = (($l10 & 64) === 0);
if ($t26) { break 1; }
$t27 = ($l9 === 0);
if ($t27) { break 1; }
$t28 = (($l14 & 1) === 0);
if ($t28) { break 1; }
$t29 = $l9; if ($t29 + 4 > $__hbN) __oob($t29);
f2786($l8, unpack('V', $__hbM, $t29)[1]);
$t30 = $l8; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l8 + 4; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = f1016(unpack('V', $__hbM, $t30)[1], unpack('V', $__hbM, $t31)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t32);
} while (false);
f483($l0, $l7, 257, 1);
$t33 = $l0 + 548; if ($t33 + 4 > $__hbN) __oob($t33);
$l7 = unpack('V', $__hbM, $t33)[1];
$t34 = $l0 + 544; if ($t34 + 4 > $__hbN) __oob($t34);
$l10 = unpack('V', $__hbM, $t34)[1];
$t35 = f1200(($l8 + 16) & 0xFFFFFFFF, $l10);
$l15 = $t35;
do {
do {
$t36 = $l10 + 8; if ($t36 + 4 > $__hbN) __oob($t36);
$l5 = unpack('V', $__hbM, $t36)[1];
$t37 = $l5 + 16; if ($t37 + 4 > $__hbN) __oob($t37);
$l0 = unpack('V', $__hbM, $t37)[1];
$t38 = ($l0 < 72);
if ($t38) { break 1; }
$l0 = (($l0 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t39 = $l5; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = ($l0 < (unpack('V', $__hbM, $t39)[1]));
if ($t40) { break 1; }
$t41 = $l5 + 16; $t42 = $l0; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
break 2;
} while (false);
$t43 = f2853($l10, 4, 72);
$l0 = $t43;
$t44 = ($l0 === 0);
if ($t44) { break 3; }
} while (false);
$t45 = $l0 + 4; $t46 = $l7; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = $l1; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 68; $t50 = 0; if ($t49 + 2 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255);
$t51 = $l0 + 66; $t52 = $l3; if ($t51 + 1 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255);
$t53 = $l0 + 65; $t54 = $l4; if ($t53 + 1 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255);
$t55 = $l0 + 64; $t56 = $l6; if ($t55 + 1 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255);
$t57 = $l0 + 56; $t58 = 4294967295; if ($t57 + 8 > $__hbN) __oob($t57);
__st64($__hbM, $t57, $t58);
$t59 = $l0 + 52; $t60 = $l9; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 48; $t62 = $l13; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 44; $t64 = $l12; if ($t63 + 4 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255); $__hbM[$t63 + 1] = chr(($t64 >> 8) & 255); $__hbM[$t63 + 2] = chr(($t64 >> 16) & 255); $__hbM[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 40; $t66 = $l15; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0 + 36; $t68 = $l11; if ($t67 + 4 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255); $__hbM[$t67 + 1] = chr(($t68 >> 8) & 255); $__hbM[$t67 + 2] = chr(($t68 >> 16) & 255); $__hbM[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l2; if ($t69 + 8 > $__hbN) __oob($t69);
$t70 = $l0 + 8; $t71 = unpack('P', $__hbM, $t69)[1]; if ($t70 + 8 > $__hbN) __oob($t70);
__st64($__hbM, $t70, $t71);
$t72 = $l2 + 8; if ($t72 + 8 > $__hbN) __oob($t72);
$t73 = $l0 + 16; $t74 = unpack('P', $__hbM, $t72)[1]; if ($t73 + 8 > $__hbN) __oob($t73);
__st64($__hbM, $t73, $t74);
$t75 = $l2 + 16; if ($t75 + 8 > $__hbN) __oob($t75);
$t76 = $l0 + 24; $t77 = unpack('P', $__hbM, $t75)[1]; if ($t76 + 8 > $__hbN) __oob($t76);
__st64($__hbM, $t76, $t77);
$t78 = $l2 + 24; if ($t78 + 4 > $__hbN) __oob($t78);
$t79 = $l0 + 32; $t80 = unpack('V', $__hbM, $t78)[1]; if ($t79 + 4 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255); $__hbM[$t79 + 2] = chr(($t80 >> 16) & 255); $__hbM[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 67; $t82 = $l14 & 1; if ($t81 + 1 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255);
} while (false);
$__hbG0 = ($l8 + 48) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1234($l0, $l1) {
$t0 = f509(1082338, 4, 1082342, 49);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1235($l0, $l1) {
$t0 = f509(1081148, 4, 1081152, 42);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1236($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = (((((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF)) & 255) === 31);
if ($t1) { break 1; }
f864(($l3 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l1 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l3 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l3 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = f410(unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], ($l3 + 16) & 0xFFFFFFFF);
$l4 = $t5;
$l5 = 1;
$t6 = $l1 + 296; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) !== 101);
if ($t7) { break 2; }
f1171($l3, $l1, $l2, 0, $l4);
$t8 = $l3 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
do {
do {
$t9 = $l3; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ord($__hbM[$t9]);
if ($t10 === 0) { break 4; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 2; } else { break 4; }
} while (false);
$l5 = 2;
break 3;
} while (false);
f2957(1069517, 177, 1069608);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l1 + 288; if ($t11 + 8 > $__hbN) __oob($t11);
$l6 = unpack('P', $__hbM, $t11)[1];
$l4 = ($l6 & 0xFFFFFFFF);
$l2 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$t12 = f893($l4, $l2, 1069624, 4);
f306(($l1 + 320) & 0xFFFFFFFF, $t12);
f337($l1);
$l5 = 1;
$t13 = $l1 + 544; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = f412(unpack('V', $__hbM, $t13)[1], $l4, $l2, 1069624, 4);
$l4 = $t14;
} while (false);
$t15 = $l0 + 4; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l5; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1237($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
f380(($l3 + 16) & 0xFFFFFFFF, $l0);
$l4 = 1;
$t0 = $l3 + 12; $t1 = 1; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
do {
do {
$t2 = $l0 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) === 109);
if ($t3) { break 1; }
f807($l0);
$l4 = 2;
$l5 = 0;
break 2;
} while (false);
$t4 = f1228($l0);
$l5 = $t4;
} while (false);
f483($l0, $l2, 1, 1);
$t5 = $l0 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 16; if ($t7 + 2 > $__hbN) __oob($t7);
$t8 = f826(unpack('V', $__hbM, $t5)[1], $l1, unpack('V', $__hbM, $t6)[1], ($l3 + 12) & 0xFFFFFFFF, $l4, $l5, 0, ((ord($__hbM[$t7]) | (ord($__hbM[$t7 + 1]) << 8))) & 1);
$l0 = $t8;
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
}

function f1238($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
f891(($l4 + 12) & 0xFFFFFFFF, $l0);
$l5 = 0;
$t0 = $l4 + 8; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
do {
do {
$t2 = f334($l0, 101);
$t3 = $t2;
if ($t3) { break 1; }
$l5 = 1;
$t4 = f1228($l0);
$l6 = $t4;
break 2;
} while (false);
$t5 = $l0 + 288; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l4 + 60; $t7 = 0; if ($t6 + 2 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = $l4 + 44; $t9 = 0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = f1238($l0, $l6, $l2, ($l4 + 44) & 0xFFFFFFFF);
$l6 = $t10;
} while (false);
f483($l0, $l3, 1, 1);
$t11 = $l0 + 544; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l0 + 548; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l3 + 16; if ($t13 + 2 > $__hbN) __oob($t13);
$t14 = f826(unpack('V', $__hbM, $t11)[1], $l1, unpack('V', $__hbM, $t12)[1], ($l4 + 8) & 0xFFFFFFFF, $l5, $l6, $l2, ((ord($__hbM[$t13]) | (ord($__hbM[$t13 + 1]) << 8))) & 1);
$l0 = $t14;
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l0;
}

function f1239($l0, $l1) {
$t0 = f509(1074906, 4, 1074910, 54);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1240($l0, $l1) {
$t0 = f509(1072886, 4, 1072890, 87);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1241($l0, $l1) {
$t0 = f509(1083076, 4, 1083080, 52);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1083132, 53);
return $t2;
}

function f1242($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 === (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
do {
do {
do {
do {
do {
$t3 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$l3 = __s8_32(ord($__hbM[$t3]));
$t4 = (__s32($l3) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = f529(($l0 + 48) & 0xFFFFFFFF);
$l2 = $t5;
$t6 = ($l2 === 4294967295);
if ($t6) { break 7; }
$t7 = f1247($l2);
$l3 = $t7;
$t8 = $l0 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 2; }
$t10 = f514($l0);
f1246(($l1 + 8) & 0xFFFFFFFF, $l0, $l2);
break 4;
} while (false);
$t11 = ($l3 === 92);
if ($t11) { break 2; }
} while (false);
$t12 = $l0 + 48; if ($t12 + 4 > $__hbN) __oob($t12);
$l3 = unpack('V', $__hbM, $t12)[1];
$t13 = f514($l0);
$t14 = $l0 + 56; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l0 + 48; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = f570($t13, ($l2 - $l3) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t14)[1]) - (unpack('V', $__hbM, $t15)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t16);
$t17 = $l0 + 52; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l0 + 56; $t19 = unpack('V', $__hbM, $t17)[1]; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$l0 = 0;
break 3;
} while (false);
$t20 = f525($l0);
} while (false);
$l0 = 166;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2988(1069644);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1069660);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1243($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$l5 = ($l1 + 48) & 0xFFFFFFFF;
while (true) {
$t0 = f514($l1);
f1244($l1, $l2, $l3 & 1);
$t1 = $l1 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
while (true) {
do {
$t2 = f529($l5);
$l6 = $t2;
$t3 = f402($l6);
$t4 = $t3;
if ($t4) { break 1; }
f512(($l4 + 8) & 0xFFFFFFFF, $l5, $l3);
$t5 = $l4 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
do {
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l8 = unpack('V', $__hbM, $t7)[1];
$t8 = $l4 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = ((((unpack('V', $__hbM, $t6)[1]) - $l8) & 0xFFFFFFFF) >= $l3);
if ($t9) { break 1; }
f2851($l2, $l3);
$t10 = $l2 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l8 = unpack('V', $__hbM, $t10)[1];
} while (false);
do {
$t11 = ($l3 === 0);
if ($t11) { break 1; }
__copy($__hbM, $l8, $l7, $l3);
} while (false);
$t12 = $l2 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l8 = ((unpack('V', $__hbM, $t12)[1]) + $l3) & 0xFFFFFFFF;
$t13 = $l2 + 4; $t14 = $l8; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l3 = 0;
$t15 = ($l6 === 92);
if ($t15) { continue 3; }
$t16 = $l2; if ($t16 + 4 > $__hbN) __oob($t16);
$l5 = unpack('V', $__hbM, $t16)[1];
$l6 = ($l8 - $l5) & 0xFFFFFFFF;
f534($l1, $l5, $l6);
$t17 = $l0 + 4; $t18 = $l6; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l5; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t21 = f514($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1244($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 48; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = ($l4 - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF;
do {
do {
do {
$t2 = $l0 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ($l4 === (unpack('V', $__hbM, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l4; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) === 117);
if ($t5) { break 2; }
} while (false);
$t6 = f758(($l0 + 48) & 0xFFFFFFFF);
$t7 = $l0 + 56; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 48; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f1298($l5, ((unpack('V', $__hbM, $t7)[1]) - (unpack('V', $__hbM, $t8)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t9);
break 2;
} while (false);
$t10 = f514($l0);
do {
do {
do {
$t11 = $l0 + 56; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
$t12 = $l0 + 52; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ($l4 === (unpack('V', $__hbM, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l4; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = ((ord($__hbM[$t14])) === 123);
if ($t15) { break 2; }
} while (false);
f1287(($l3 + 24) & 0xFFFFFFFF, $l0);
$t16 = $l3 + 28; if ($t16 + 4 > $__hbN) __oob($t16);
$l4 = unpack('V', $__hbM, $t16)[1];
$t17 = $l3 + 24; if ($t17 + 4 > $__hbN) __oob($t17);
$l6 = unpack('V', $__hbM, $t17)[1];
break 2;
} while (false);
$t18 = f514($l0);
f1290(($l3 + 32) & 0xFFFFFFFF, $l0);
$t19 = $l3 + 36; if ($t19 + 4 > $__hbN) __oob($t19);
$l4 = unpack('V', $__hbM, $t19)[1];
$t20 = $l3 + 32; if ($t20 + 4 > $__hbN) __oob($t20);
$l6 = unpack('V', $__hbM, $t20)[1];
} while (false);
do {
do {
do {
$t21 = ($l6 + 1) & 0xFFFFFFFF;
if ($t21 === 0) { break 1; } elseif ($t21 === 1) { break 3; } elseif ($t21 === 2) { break 2; } elseif ($t21 === 3) { break 2; } else { break 1; }
} while (false);
$t22 = $l0 + 56; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l0 + 48; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = f1298($l5, ((unpack('V', $__hbM, $t22)[1]) - (unpack('V', $__hbM, $t23)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t24);
break 3;
} while (false);
$t25 = $l0 + 56; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l0 + 48; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = f1298($l5, ((unpack('V', $__hbM, $t25)[1]) - (unpack('V', $__hbM, $t26)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t27);
break 2;
} while (false);
do {
do {
do {
$t28 = $l2;
if ($t28) { break 1; }
$t29 = f403($l4);
$t30 = $t29;
if ($t30) { break 2; }
break 3;
} while (false);
$t31 = f1281($l4);
$t32 = ($t31 === 0);
if ($t32) { break 2; }
} while (false);
do {
$t33 = ($l4 < 128);
if ($t33) { break 1; }
$t34 = $l3 + 44; $t35 = 0; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
f395(($l3 + 8) & 0xFFFFFFFF, $l4, ($l3 + 44) & 0xFFFFFFFF);
$t36 = $l3 + 8; if ($t36 + 4 > $__hbN) __oob($t36);
$l6 = unpack('V', $__hbM, $t36)[1];
do {
$t37 = $l1 + 8; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = $l1 + 4; if ($t38 + 4 > $__hbN) __oob($t38);
$l4 = unpack('V', $__hbM, $t38)[1];
$t39 = $l3 + 12; if ($t39 + 4 > $__hbN) __oob($t39);
$l0 = unpack('V', $__hbM, $t39)[1];
$t40 = ((((unpack('V', $__hbM, $t37)[1]) - $l4) & 0xFFFFFFFF) >= $l0);
if ($t40) { break 1; }
f2851($l1, $l0);
$t41 = $l1 + 4; if ($t41 + 4 > $__hbN) __oob($t41);
$l4 = unpack('V', $__hbM, $t41)[1];
} while (false);
do {
$t42 = ($l0 === 0);
if ($t42) { break 1; }
__copy($__hbM, $l4, $l6, $l0);
} while (false);
$t43 = $l1 + 4; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = $l1 + 4; $t45 = ((unpack('V', $__hbM, $t43)[1]) + $l0) & 0xFFFFFFFF; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
break 3;
} while (false);
do {
$t46 = $l1 + 4; if ($t46 + 4 > $__hbN) __oob($t46);
$l0 = unpack('V', $__hbM, $t46)[1];
$t47 = $l1 + 8; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = ($l0 !== (unpack('V', $__hbM, $t47)[1]));
if ($t48) { break 1; }
f2856($l1);
$t49 = $l1 + 4; if ($t49 + 4 > $__hbN) __oob($t49);
$l0 = unpack('V', $__hbM, $t49)[1];
} while (false);
$t50 = $l0; $t51 = $l4; if ($t50 + 1 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255);
$t52 = $l1 + 4; if ($t52 + 4 > $__hbN) __oob($t52);
$t53 = $l1 + 4; $t54 = ((unpack('V', $__hbM, $t52)[1]) + 1) & 0xFFFFFFFF; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
break 2;
} while (false);
f759(($l3 + 16) & 0xFFFFFFFF, $l0);
$t55 = $l3 + 16; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = $l3 + 20; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = f570($l4, unpack('V', $__hbM, $t55)[1], unpack('V', $__hbM, $t56)[1]);
f306(($l0 + 152) & 0xFFFFFFFF, $t57);
} while (false);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f1245($l0) {
global $__hbM, $__hbN;
$t0 = ((($l0 > 918015)) ? 1064353 : ((($l0 >> (9 & 31)) + 1119104) & 0xFFFFFFFF)); if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (((((ord($__hbM[$t0])) << (5 & 31)) & 0xFFFFFFFF) + (($l0 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1121088; if ($t1 + 1 > $__hbN) __oob($t1);
return (((int)((($l0 & 2097150) === 8204))) | ((ord($__hbM[$t1])) >> (($l0 & 7) & 31))) & 1;
}

function f1246($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 28; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$l4 = ($l1 + 48) & 0xFFFFFFFF;
do {
while (true) {
do {
do {
$t2 = f529($l4);
$l5 = $t2;
$t3 = ($l5 === 4294967295);
if ($t3) { break 1; }
$t4 = f403($l5);
$t5 = $t4;
if ($t5) { break 2; }
$t6 = ($l5 !== 92);
if ($t6) { break 1; }
f524(($l3 + 16) & 0xFFFFFFFF, $l1, ($l3 + 28) & 0xFFFFFFFF);
$t7 = $l3 + 20; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l3 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
break 4;
} while (false);
f512(($l3 + 8) & 0xFFFFFFFF, $l4, $l2);
$t9 = $l3 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
$t10 = $l3 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = unpack('V', $__hbM, $t10)[1];
break 3;
} while (false);
$t11 = f514($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0; $t13 = $l4; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 4; $t15 = $l5; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1247($l0) {
global $__hbM, $__hbN;
$t0 = ((($l0 > 261631)) ? 1064353 : ((($l0 >> (9 & 31)) + 1118464) & 0xFFFFFFFF)); if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (((((ord($__hbM[$t0])) << (5 & 31)) & 0xFFFFFFFF) + (($l0 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1121088; if ($t1 + 1 > $__hbN) __oob($t1);
return ((ord($__hbM[$t1])) >> (($l0 & 7) & 31)) & 1;
}

function f1248($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 8; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
do {
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l0; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = ($l3 - (unpack('V', $__hbM, $t4)[1])) & 0xFFFFFFFF;
$t5 = $l2 + 12; $t6 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = ($l1 > $l4);
if ($t7) { break 2; }
$l1 = ($l3 - $l1) & 0xFFFFFFFF;
$t8 = $l1; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = (__s32((__s8_32(ord($__hbM[$t8])))) >= __s32(4294967232));
if ($t9) { break 3; }
f2957(1070576, 87, 1070620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2957(1070508, 67, 1070544);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l2 + 28; $t11 = 7; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 20; $t13 = 7; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 24; $t15 = ($l2 + 12) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 16; $t17 = ($l2 + 8) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
f2957(1062521, ($l2 + 16) & 0xFFFFFFFF, 1070560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l0 + 8; $t19 = $l1; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1249($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = ((unpack('V', $__hbM, $t0)[1]) >= $l1);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = ((((unpack('V', $__hbM, $t3)[1]) + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF;
$t4 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = $l2; $t6 = (ord($__hbM[$t4])) | 2; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$t7 = $l0 + 28; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = ((ord($__hbM[$t7])) === 1);
if ($t8) { break 1; }
$t9 = $l0 + 24; $t10 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
$t11 = $l0 + 28; $t12 = 257; if ($t11 + 2 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255);
}

function f1250($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 212; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = f2791(unpack('V', $__hbM, $t0)[1]);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 64; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l0 + 164) & 0xFFFFFFFF;
$l0 = unpack('V', $__hbM, $t3)[1];
$t5 = f1251($l0, ($l1 + $l0) & 0xFFFFFFFF);
f306($t4, $t5);
} while (false);
}

function f1251($l0, $l1) {
$t0 = f447(1076513, 40);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1252($l0) {
f1278($l0);
$t0 = f1274($l0);
$t1 = f1273($l0, 150);
return $t1;
}

function f1253($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = f621($l1);
$l2 = $t0;
$t1 = $l2 & 1;
if ($t1) { break 1; }
$t2 = $l0; $t3 = 4294967295; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
return;
} while (false);
do {
$t4 = (($l2 & 8421376) === 0);
if ($t4) { break 1; }
f1264($l0, $l1);
return;
} while (false);
$l2 = $l2 & 16777215;
$t5 = $l0 + 4; $t6 = $l2 >> (16 & 31); if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = ($l2 >> (8 & 31)) & 127; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l1 + 8; $t11 = ((unpack('V', $__hbM, $t9)[1]) + 2) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
}

function f1254($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 130;
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
do {
do {
$t3 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) === 62);
if ($t4) { break 1; }
$t5 = $l2; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) !== 61);
if ($t6) { break 3; }
$l1 = 106;
$l3 = 1;
break 2;
} while (false);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = $l0 + 56; $t8 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l1 = 137;
$t9 = ($l4 === $l3);
if ($t9) { break 2; }
do {
$t10 = $l4; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) === 62);
if ($t11) { break 1; }
$t12 = $l4; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) !== 61);
if ($t13) { break 3; }
$l1 = 140;
$l3 = 2;
break 2;
} while (false);
$l4 = ($l2 + 2) & 0xFFFFFFFF;
$t14 = $l0 + 56; $t15 = $l4; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$l1 = 138;
$t16 = ($l4 === $l3);
if ($t16) { break 2; }
$t17 = $l4; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = ((ord($__hbM[$t17])) !== 61);
if ($t18) { break 2; }
$l1 = 139;
$l3 = 3;
} while (false);
$t19 = $l0 + 56; $t20 = ($l2 + $l3) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
return $l1;
}

function f1255($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = ((unpack('V', $__hbM, $t0)[1]) + 1) & 0xFFFFFFFF;
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
f1256(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, ($l4 - $l3) & 0xFFFFFFFF);
do {
do {
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 1);
if ($t3) { break 1; }
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 56; $t6 = ((($l3 + (unpack('V', $__hbM, $t4)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l0 = 160;
break 2;
} while (false);
$t7 = $l0 + 56; $t8 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 64; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 48; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = f515(unpack('V', $__hbM, $t9)[1], ($l4 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t11);
$l0 = 0;
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1256($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1407(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, ($l2 + $l3) & 0xFFFFFFFF);
$l3 = 1;
do {
do {
$t0 = $l4 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]) & 1;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t2 = $l4 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f1468(unpack('V', $__hbM, $t2)[1], $l2);
$l2 = $t3;
} while (false);
$t4 = $l0 + 4; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f1257($l0) {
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
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
do {
do {
do {
do {
$t0 = $l0 + 212; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = f2792(unpack('V', $__hbM, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l0 + 56; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = $l0 + 52; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l2 === $l3);
if ($t5) { break 2; }
$t6 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$l4 = ord($__hbM[$t6]);
$t7 = ($l4 === 60);
if ($t7) { break 4; }
$t8 = ($l4 === 123);
if ($t8) { break 3; }
$t9 = $l0 + 60; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
while (true) {
do {
do {
do {
$t10 = ($l5 >= $l2);
if ($t10) { break 1; }
$l4 = 0;
do {
while (true) {
$l6 = ($l2 + $l4) & 0xFFFFFFFF;
$t11 = ($l6 === $l3);
if ($t11) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t12 = $l6; if ($t12 + 1 > $__hbN) __oob($t12);
$l6 = ord($__hbM[$t12]);
$t13 = $l6 + 1084608; if ($t13 + 1 > $__hbN) __oob($t13);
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
$l7 = ($l2 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
$t17 = ($l4 === 32);
if ($t17) { break 3; }
$l6 = ($l2 + $l4) & 0xFFFFFFFF;
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l8;
$t18 = $l6; if ($t18 + 1 > $__hbN) __oob($t18);
$l6 = ord($__hbM[$t18]);
$t19 = $l6 + 1084608; if ($t19 + 1 > $__hbN) __oob($t19);
$t20 = ((ord($__hbM[$t19])) === 0);
if ($t20) { continue 1; }
break;
}
$l4 = ($l8 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t21 = $l0 + 56; $t22 = ($l2 + $l4) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 15; $t24 = $l6; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$l4 = 167;
$t25 = ($l6 === 60);
if ($t25) { break 7; }
$t26 = ($l6 === 123);
if ($t26) { break 7; }
$t27 = f526($l0, ($l1 + 15) & 0xFFFFFFFF);
break 4;
} while (false);
$l2 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = f1258($l0);
$l4 = $t28;
break 4;
} while (false);
$l4 = 0;
break 3;
} while (false);
$t29 = f514($l0);
$l4 = 109;
break 2;
} while (false);
$t30 = f514($l0);
$l4 = 107;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
}

function f1258($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 !== $l2);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
do {
do {
do {
do {
$t3 = $l1; if ($t3 + 1 > $__hbN) __oob($t3);
$l3 = ord($__hbM[$t3]);
$t4 = ($l3 + 4294967173) & 0xFFFFFFFF;
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 3; } else { break 1; }
} while (false);
$t5 = ($l3 === 60);
if ($t5) { break 5; }
} while (false);
$t6 = $l0 + 221; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ord($__hbM[$t6]);
if ($t7) { break 3; }
$t8 = $l0 + 60; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$l5 = $l1;
do {
while (true) {
do {
do {
do {
$t9 = ($l4 >= $l5);
if ($t9) { break 1; }
$l3 = 0;
while (true) {
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$t10 = ($l6 === $l2);
if ($t10) { break 6; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t11 = $l6; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = (ord($__hbM[$t11])) + 1088384; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
$t14 = ($l3 === 32);
if ($t14) { break 3; }
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l8;
$t15 = $l6; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = (ord($__hbM[$t15])) + 1088384; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = ((ord($__hbM[$t16])) === 0);
if ($t17) { continue 1; }
break;
}
$l3 = ($l8 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t18 = $l0 + 56; $t19 = ($l5 + $l3) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$s0 = 167;
return $s0;
} while (false);
$l5 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = $l0 + 56; $t21 = $l2; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$s0 = (($l2 > $l1)) ? 4294967207 : 0;
return $s0;
} while (false);
$t22 = $l0 + 221; if ($t22 + 1 > $__hbN) __oob($t22);
$t23 = ord($__hbM[$t22]);
if ($t23) { break 2; }
$t24 = f514($l0);
$s0 = 132;
return $s0;
} while (false);
$t25 = $l0 + 221; if ($t25 + 1 > $__hbN) __oob($t25);
$t26 = ord($__hbM[$t25]);
if ($t26) { break 1; }
$t27 = f514($l0);
$s0 = 109;
return $s0;
} while (false);
$t28 = f1305($l0);
$s0 = $t28;
return $s0;
} while (false);
do {
$t29 = f621(($l0 + 48) & 0xFFFFFFFF);
$l3 = $t29;
$t30 = (($l3 & 1) === 0);
if ($t30) { break 1; }
$l3 = $l3 >> (16 & 31);
$t31 = ((((($l3 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t31) { break 1; }
do {
$l3 = (($l3 & 255) + 4294967263) & 0xFFFFFFFF;
$t32 = ($l3 > 29);
if ($t32) { break 1; }
$t33 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 536887297;
if ($t33) { break 2; }
} while (false);
$t34 = f1306($l0);
$s0 = 167;
return $s0;
} while (false);
$t35 = f514($l0);
return 107;
}

function f1259($l0, $l1) {
do {
do {
do {
do {
do {
$t0 = (($l0 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } elseif ($t0 === 4) { break 5; } else { break 1; }
} while (false);
f2953(1067337, 40, 1070128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = (int)((((($l1 + 4294967248) & 0xFFFFFFFF) & 255) < 10));
return $s0;
} while (false);
$s0 = (int)((($l1 & 254) === 48));
return $s0;
} while (false);
$s0 = (int)((($l1 & 248) === 48));
return $s0;
} while (false);
$l0 = $l1 & 255;
return (($l0 > 96)) ? ((int)(($l0 < 103))) : ((($l0 > 64)) ? ((int)(($l0 < 71))) : ((int)((((($l1 + 4294967248) & 0xFFFFFFFF) & 255) < 10))));
}

function f1260($l0, $l1) {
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
$l3 = ($l1 + 48) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
$l5 = $l4 ^ 1;
$l6 = 0;
do {
do {
do {
while (true) {
do {
do {
do {
do {
$t0 = f758($l3);
$l4 = $t0;
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = f2773($l4);
$t3 = $t2;
if ($t3) { break 3; }
$l7 = $l6 & 1;
$l6 = 0;
$t4 = $l7;
if ($t4) { continue 5; }
$t5 = ((int)(($l4 === 47))) & $l5;
if ($t5) { break 2; }
$l6 = 0;
$t6 = ($l4 + 4294967205) & 0xFFFFFFFF;
if ($t6 === 0) { break 7; } elseif ($t6 === 1) { break 4; } elseif ($t6 === 2) { break 6; } else { continue 5; }
} while (false);
$t7 = $l1 + 64; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l1 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1 + 48; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = f1261(unpack('V', $__hbM, $t7)[1], ((unpack('V', $__hbM, $t8)[1]) - (unpack('V', $__hbM, $t9)[1])) & 0xFFFFFFFF);
f306(($l1 + 152) & 0xFFFFFFFF, $t10);
break 7;
} while (false);
$t11 = $l1 + 56; if ($t11 + 4 > $__hbN) __oob($t11);
$l5 = unpack('V', $__hbM, $t11)[1];
break 8;
} while (false);
$t12 = $l1 + 64; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l1 + 56; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1 + 48; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = f1261(unpack('V', $__hbM, $t12)[1], ((unpack('V', $__hbM, $t13)[1]) - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF);
f306(($l1 + 152) & 0xFFFFFFFF, $t15);
break 5;
} while (false);
$l6 = 1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
continue 3;
} while (false);
$l4 = 1;
continue 2;
} while (false);
break;
}
$t16 = $l1 + 52; if ($t16 + 4 > $__hbN) __oob($t16);
$l5 = unpack('V', $__hbM, $t16)[1];
$t17 = $l1 + 56; $t18 = $l5; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$l8 = ($l1 + 152) & 0xFFFFFFFF;
$t19 = $l1 + 48; if ($t19 + 4 > $__hbN) __oob($t19);
$l9 = unpack('V', $__hbM, $t19)[1];
$l7 = 0;
$l3 = 0;
while (true) {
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
$t20 = $l1 + 56; if ($t20 + 4 > $__hbN) __oob($t20);
$l4 = unpack('V', $__hbM, $t20)[1];
$t21 = $l1 + 52; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ($l4 === (unpack('V', $__hbM, $t21)[1]));
if ($t22) { break 1; }
do {
$t23 = $l4; if ($t23 + 1 > $__hbN) __oob($t23);
$l6 = ord($__hbM[$t23]);
$t24 = ($l6 === 36);
if ($t24) { break 1; }
$t25 = ($l6 === 95);
if ($t25) { break 1; }
$t26 = (((($l6 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t26) { break 1; }
$t27 = ((((($l6 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t27) { break 2; }
} while (false);
$t28 = f514($l1);
$l4 = 1;
$t29 = ($l6 + 4294967196) & 0xFFFFFFFF;
if ($t29 === 0) { break 7; } elseif ($t29 === 1) { break 9; } elseif ($t29 === 2) { break 9; } elseif ($t29 === 3) { break 11; } elseif ($t29 === 4) { break 9; } elseif ($t29 === 5) { break 10; } elseif ($t29 === 6) { break 9; } elseif ($t29 === 7) { break 9; } elseif ($t29 === 8) { break 9; } elseif ($t29 === 9) { break 3; } else { break 2; }
} while (false);
$t30 = $l0 + 5; $t31 = $l3; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$t32 = $l0 + 4; $t33 = $l7; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = $l0; $t35 = (($l9 ^ 4294967295) + $l5) & 0xFFFFFFFF; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$t36 = ($l6 + 4294967181) & 0xFFFFFFFF;
if ($t36 === 0) { break 2; } elseif ($t36 === 1) { break 7; } elseif ($t36 === 2) { break 3; } elseif ($t36 === 3) { break 6; } elseif ($t36 === 4) { break 7; } elseif ($t36 === 5) { break 7; } elseif ($t36 === 6) { break 4; } else { break 7; }
} while (false);
$l4 = 4;
break 8;
} while (false);
$l4 = 8;
break 7;
} while (false);
$l4 = 16;
break 6;
} while (false);
$l4 = 32;
break 5;
} while (false);
$l4 = 64;
break 4;
} while (false);
$l4 = 128;
break 3;
} while (false);
f759(($l2 + 8) & 0xFFFFFFFF, $l1);
$t37 = $l2 + 8; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = $l2 + 12; if ($t38 + 4 > $__hbN) __oob($t38);
f2783($l2, unpack('V', $__hbM, $t37)[1], unpack('V', $__hbM, $t38)[1], 1);
$t39 = $l2; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l2 + 4; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = f1262($l6, unpack('V', $__hbM, $t39)[1], unpack('V', $__hbM, $t40)[1]);
$l4 = $t41;
break 3;
} while (false);
$l4 = 2;
} while (false);
do {
$t42 = $l4 & $l7;
if ($t42) { break 1; }
$l7 = $l4 | $l7;
continue 3;
} while (false);
f759(($l2 + 24) & 0xFFFFFFFF, $l1);
$t43 = $l2 + 24; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = $l2 + 28; if ($t44 + 4 > $__hbN) __oob($t44);
f2783(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t43)[1], unpack('V', $__hbM, $t44)[1], 1);
$t45 = $l2 + 16; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = $l2 + 20; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = f1263($l6, unpack('V', $__hbM, $t45)[1], unpack('V', $__hbM, $t46)[1]);
$l4 = $t47;
} while (false);
f306($l8, $l4);
$l3 = 1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1261($l0, $l1) {
$t0 = f447(1075087, 31);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1262($l0, $l1, $l2) {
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
f743(($l3 + 12) & 0xFFFFFFFF, 1061949, ($l3 + 24) & 0xFFFFFFFF);
$t6 = f2632(($l3 + 12) & 0xFFFFFFFF);
$t7 = f2628($t6, $l1, $l2);
$l0 = $t7;
$t8 = $l3 + 28; $t9 = 14; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 24; $t11 = 1072132; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f743(($l3 + 12) & 0xFFFFFFFF, 1062740, ($l3 + 24) & 0xFFFFFFFF);
$t12 = f2765($l0, ($l3 + 12) & 0xFFFFFFFF);
$l0 = $t12;
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1263($l0, $l1, $l2) {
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
f743(($l3 + 12) & 0xFFFFFFFF, 1061891, ($l3 + 24) & 0xFFFFFFFF);
$t6 = f2632(($l3 + 12) & 0xFFFFFFFF);
$t7 = f2628($t6, $l1, $l2);
$t8 = f2633($t7, 1074135, 31);
$l0 = $t8;
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1264($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = __rotl64((unpack('P', $__hbM, $t0)[1]), 32); if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$l3 = 4294967295;
do {
$t3 = f748(($l2 + 8) & 0xFFFFFFFF);
$l4 = $t3;
$t4 = ($l4 === 4294967295);
if ($t4) { break 1; }
do {
$t5 = f748(($l2 + 8) & 0xFFFFFFFF);
$l5 = $t5;
$t6 = ($l5 === 4294967295);
if ($t6) { break 1; }
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l1 + 8; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 4; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$l3 = $l4;
} while (false);
$t12 = $l0; $t13 = $l3; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2988(1070436);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1265($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 4; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l1 + 8; $t2 = __rotl64((unpack('P', $__hbM, $t0)[1]), 32); if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
do {
$t3 = f748(($l1 + 8) & 0xFFFFFFFF);
$l2 = $t3;
$t4 = ($l2 !== 4294967295);
if ($t4) { break 1; }
f2988(1070404);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l1 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f1266($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 4; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l1 + 8; $t2 = __rotl64((unpack('P', $__hbM, $t0)[1]), 32); if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
do {
$t3 = f748(($l1 + 8) & 0xFFFFFFFF);
$l0 = $t3;
$t4 = ($l0 !== 4294967295);
if ($t4) { break 1; }
f2988(1070420);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1267($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 16; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = f2621($l6, ($l5 + 16) & 0xFFFFFFFF);
$l11 = $t2;
$t3 = $l5 + 20; $t4 = ($l5 + 16) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f469($l1, 1, $l6);
$t5 = $l5 + 28; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 24; $t8 = ($l5 + 20) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f1325(($l5 + 8) & 0xFFFFFFFF, $l1, $l11, ($l5 + 24) & 0xFFFFFFFF, 1067612);
$t9 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l7 = unpack('V', $__hbM, $t10)[1];
do {
do {
$t11 = $l5 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ((unpack('V', $__hbM, $t11)[1]) !== 1);
if ($t12) { break 1; }
$l8 = ($l6 + $l7) & 0xFFFFFFFF;
$t13 = $l8; if ($t13 + 1 > $__hbN) __oob($t13);
$l9 = ord($__hbM[$t13]);
$l10 = (($l11 & 0xFFFFFFFF)) >> (25 & 31);
$t14 = $l8; $t15 = $l10; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l1 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = (((($l6 + ((unpack('V', $__hbM, $t16)[1]) & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t18 = $l10; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l1 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l1 + 12; $t21 = ((unpack('V', $__hbM, $t19)[1]) + 1) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l1 + 8; $t24 = ((unpack('V', $__hbM, $t22)[1]) - ($l9 & 1)) & 0xFFFFFFFF; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$l1 = 0;
$l6 = ($l6 + (__mul32(((0 - $l7) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$t25 = (($l6 + 4294967292) & 0xFFFFFFFF); $t26 = $l4; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = (($l6 + 4294967288) & 0xFFFFFFFF); $t28 = $l3; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = (($l6 + 4294967284) & 0xFFFFFFFF); $t30 = $l2; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$l1 = ($l6 + (__mul32(((0 - $l7) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$l7 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t31 = $l7; if ($t31 + 4 > $__hbN) __oob($t31);
$l6 = unpack('V', $__hbM, $t31)[1];
$t32 = $l7; $t33 = $l4; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$l7 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t34 = $l7; if ($t34 + 4 > $__hbN) __oob($t34);
$l1 = unpack('V', $__hbM, $t34)[1];
$t35 = $l7; $t36 = $l3; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$t37 = $l0 + 4; $t38 = $l6; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0; $t40 = $l1; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f1268($l0, $l1) {
$t0 = f447(1079859, 30);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1269($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 15; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l6 + 13; $t3 = 1; if ($t2 + 2 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255);
$t4 = $l6 + 12; $t5 = $l3; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = $l6 + 8; $t7 = 0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l6 + 4; $t9 = $l2; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l6; $t11 = $l1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f1402($l0, $l6, $l4, $l5);
$__hbG0 = ($l6 + 16) & 0xFFFFFFFF;
}

function f1270($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = ($l0 + 80) & 0xFFFFFFFF;
do {
$t0 = $l0 + 136; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 2);
if ($t1) { break 1; }
f430(($l2 + 8) & 0xFFFFFFFF);
__copy($__hbM, $l3, ($l2 + 8) & 0xFFFFFFFF, 72);
} while (false);
$t2 = $l0 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
f1271($l2, $l3, $l1, ($l4 - $l1) & 0xFFFFFFFF);
do {
do {
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) !== 1);
if ($t4) { break 1; }
$l3 = 2;
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = ((($l1 + (unpack('V', $__hbM, $t5)[1])) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
$t6 = $l0 + 56; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 64; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 48; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l0 + 176) & 0xFFFFFFFF;
$l0 = unpack('V', $__hbM, $t9)[1];
f1269($t10, unpack('V', $__hbM, $t8)[1], ($l1 - $l0) & 0xFFFFFFFF, 2, $l0, ($l4 - $l0) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l0 + 56; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 64; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l0 + 48; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = f1268(unpack('V', $__hbM, $t13)[1], ($l4 - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t15);
$l3 = 0;
} while (false);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
return $l3;
}

function f1271($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 8; $t1 = 1; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
do {
do {
$t2 = $l1 + 64; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l3 >= $l5);
if ($t3) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t4 = $l1 + 60; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l1 + 48; if ($t5 + 4 > $__hbN) __oob($t5);
global $__hbT;
($__hbT[unpack('V', $__hbM, $t5)[1]])($l4, $l1, ($l4 + 8) & 0xFFFFFFFF, $l2, $l3, unpack('V', $__hbM, $t4)[1], $l5);
$t6 = $l4 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = unpack('V', $__hbM, $t6)[1];
$t7 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
} while (false);
$t8 = $l0 + 4; $t9 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

