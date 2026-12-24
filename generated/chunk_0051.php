<?php
namespace AstroValidation;
function f1710($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = __mul32((unpack('V', $__hbM, $t0)[1]), 20);
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
while (true) {
$l6 = $l4;
do {
do {
do {
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = $l6; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) <= $l5);
if ($t5) { break 4; }
$t6 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$t7 = ($l4 === 0);
if ($t7) { break 3; }
$t8 = $l0 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = ($l4 - (unpack('V', $__hbM, $t8)[1])) & 0xFFFFFFFF;
$t9 = $l0 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l4 < (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 2; }
f1711($l0, $l2);
break 3;
} while (false);
do {
$t11 = ($l5 === 4294967295);
if ($t11) { break 1; }
do {
$t12 = $l2; if ($t12 + 4 > $__hbN) __oob($t12);
$l6 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l6 === 0);
if ($t13) { break 1; }
do {
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l6 = ($l6 - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l6 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
f1711($l0, $l2);
break 2;
} while (false);
$t17 = $l0 + 16; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l2; $t19 = ((unpack('V', $__hbM, $t17)[1]) + $l6) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
$t20 = $l1; if ($t20 + 4 > $__hbN) __oob($t20);
$l6 = unpack('V', $__hbM, $t20)[1];
$t21 = ($l6 === 0);
if ($t21) { break 1; }
do {
$t22 = $l0 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$l6 = ($l6 - (unpack('V', $__hbM, $t22)[1])) & 0xFFFFFFFF;
$t23 = $l0 + 12; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = ($l6 < (unpack('V', $__hbM, $t23)[1]));
if ($t24) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t25 = $l0 + 16; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l1; $t27 = ((unpack('V', $__hbM, $t25)[1]) + $l6) & 0xFFFFFFFF; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
do {
$t28 = $l1 + 32; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = ((unpack('V', $__hbM, $t28)[1]) === 0);
if ($t29) { break 1; }
f1615($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
do {
$t30 = $l1 + 52; if ($t30 + 4 > $__hbN) __oob($t30);
$l6 = unpack('V', $__hbM, $t30)[1];
$t31 = ($l6 === 0);
if ($t31) { break 1; }
f1616($l0, $l6);
} while (false);
do {
$t32 = $l1 + 56; if ($t32 + 1 > $__hbN) __oob($t32);
$t33 = ((ord($__hbM[$t32])) === 255);
if ($t33) { break 1; }
f1617($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t34 = $l1 + 64; if ($t34 + 4 > $__hbN) __oob($t34);
$l6 = unpack('V', $__hbM, $t34)[1];
$t35 = ($l6 === 0);
if ($t35) { break 1; }
f1618($l0, $l6);
} while (false);
f1619($l0, ($l1 + 68) & 0xFFFFFFFF);
$t36 = $l1 + 84; if ($t36 + 4 > $__hbN) __oob($t36);
f1620($l0, unpack('V', $__hbM, $t36)[1]);
do {
$t37 = $l1 + 4; if ($t37 + 4 > $__hbN) __oob($t37);
$l6 = unpack('V', $__hbM, $t37)[1];
$t38 = ($l6 === 0);
if ($t38) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t39 = $l0 + 8; if ($t39 + 4 > $__hbN) __oob($t39);
$l6 = ($l6 - (unpack('V', $__hbM, $t39)[1])) & 0xFFFFFFFF;
$t40 = $l0 + 12; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = ($l6 < (unpack('V', $__hbM, $t40)[1]));
if ($t41) { break 1; }
f1711($l0, $l3);
break 2;
} while (false);
$t42 = $l0 + 16; if ($t42 + 4 > $__hbN) __oob($t42);
$t43 = $l3; $t44 = ((unpack('V', $__hbM, $t42)[1]) + $l6) & 0xFFFFFFFF; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
} while (false);
do {
$t45 = $l2 + 4; if ($t45 + 4 > $__hbN) __oob($t45);
$l6 = unpack('V', $__hbM, $t45)[1];
$t46 = ($l6 === 0);
if ($t46) { break 1; }
$l3 = ($l2 + 4) & 0xFFFFFFFF;
do {
$t47 = $l0 + 8; if ($t47 + 4 > $__hbN) __oob($t47);
$l6 = ($l6 - (unpack('V', $__hbM, $t47)[1])) & 0xFFFFFFFF;
$t48 = $l0 + 12; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = ($l6 < (unpack('V', $__hbM, $t48)[1]));
if ($t49) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t50 = $l0 + 16; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = $l3; $t52 = ((unpack('V', $__hbM, $t50)[1]) + $l6) & 0xFFFFFFFF; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
} while (false);
return;
} while (false);
$t53 = $l0 + 16; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l2; $t55 = ((unpack('V', $__hbM, $t53)[1]) + $l4) & 0xFFFFFFFF; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
$l5 = 4294967295;
$t56 = $l1; if ($t56 + 4 > $__hbN) __oob($t56);
$l4 = unpack('V', $__hbM, $t56)[1];
$t57 = ($l4 === 0);
if ($t57) { break 1; }
do {
$t58 = $l0 + 8; if ($t58 + 4 > $__hbN) __oob($t58);
$l4 = ($l4 - (unpack('V', $__hbM, $t58)[1])) & 0xFFFFFFFF;
$t59 = $l0 + 12; if ($t59 + 4 > $__hbN) __oob($t59);
$t60 = ($l4 < (unpack('V', $__hbM, $t59)[1]));
if ($t60) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t61 = $l0 + 16; if ($t61 + 4 > $__hbN) __oob($t61);
$t62 = $l1; $t63 = ((unpack('V', $__hbM, $t61)[1]) + $l4) & 0xFFFFFFFF; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
} while (false);
$l4 = ($l6 + 20) & 0xFFFFFFFF;
f1646($l0, $l6);
$l3 = ($l3 + 4294967276) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1711($l0, $l1) {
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
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 < (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l2 + 8; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 20; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$l5 = ($l4 + 10) & 0xFFFFFFFF;
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l6 = unpack('V', $__hbM, $t6)[1];
$l7 = (($l5 < $l6)) ? $l5 : $l6;
$l5 = ($l4 + 2) & 0xFFFFFFFF;
$l8 = (($l7 > $l5)) ? $l7 : $l5;
$t7 = $l0; if ($t7 + 4 > $__hbN) __oob($t7);
$l9 = unpack('V', $__hbM, $t7)[1];
$l4 = ((((($l4 << (3 & 31)) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
do {
while (true) {
do {
$t8 = ($l5 < $l7);
if ($t8) { break 1; }
$l10 = 4294967295;
$t9 = ($l6 !== $l8);
if ($t9) { break 3; }
$l5 = $l6;
break 5;
} while (false);
$t10 = $l4; if ($t10 + 4 > $__hbN) __oob($t10);
$l10 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l3 < $l10);
if ($t11) { break 4; }
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = f1612(($l9 + (($l8 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l6 - $l8) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$l5 = ($t12 + $l8) & 0xFFFFFFFF;
$t13 = ($l5 >= $l6);
if ($t13) { break 2; }
$t14 = (($l9 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t14 + 4 > $__hbN) __oob($t14);
$l10 = unpack('V', $__hbM, $t14)[1];
break 2;
} while (false);
$t15 = $l2 + 12; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; if ($t17 + 4 > $__hbN) __oob($t17);
$l9 = unpack('V', $__hbM, $t17)[1];
$t18 = $l0 + 20; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = f1612($l9, unpack('V', $__hbM, $t18)[1], ($l2 + 12) & 0xFFFFFFFF);
$l5 = $t19;
$t20 = (($l9 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t20 + 4 > $__hbN) __oob($t20);
$l10 = unpack('V', $__hbM, $t20)[1];
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t21 = $l0 + 20; $t22 = $l5; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$l4 = ($l9 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t23 = $l4; if ($t23 + 4 > $__hbN) __oob($t23);
$l5 = unpack('V', $__hbM, $t23)[1];
$t24 = $l0 + 8; $t25 = $l5; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 4; if ($t26 + 4 > $__hbN) __oob($t26);
$l4 = unpack('V', $__hbM, $t26)[1];
$t27 = $l0 + 16; $t28 = ($l5 - $l4) & 0xFFFFFFFF; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 12; $t30 = ($l10 - $l5) & 0xFFFFFFFF; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1; $t32 = ($l3 - $l4) & 0xFFFFFFFF; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1712($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = ((unpack('V', $__hbM, $t8)[1]) << (5 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
f1742($l0, $l3);
$l2 = ($l2 + 4294967264) & 0xFFFFFFFF;
$l3 = ($l3 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 24; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
f1694($l0, $l2);
} while (false);
do {
$t13 = $l1 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t15 = $l0 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = ($l2 - (unpack('V', $__hbM, $t15)[1])) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ($l2 < (unpack('V', $__hbM, $t16)[1]));
if ($t17) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t18 = $l0 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l3; $t20 = ((unpack('V', $__hbM, $t18)[1]) + $l2) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
}

function f1713($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = ((unpack('V', $__hbM, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
while (true) {
do {
do {
$t10 = ($l3 === 0);
if ($t10) { break 1; }
$t11 = $l2; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) === 255);
if ($t12) { break 2; }
f1734($l0, $l2);
break 2;
} while (false);
do {
$t13 = $l1 + 24; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
f1694($l0, $l2);
} while (false);
do {
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = ($l2 - (unpack('V', $__hbM, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l2 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t20 = $l0 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l3; $t22 = ((unpack('V', $__hbM, $t20)[1]) + $l2) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
return;
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1714($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1734($l0, ($l1 + 8) & 0xFFFFFFFF);
f1617($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1715($l0, $l1) {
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
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = ($l3 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l3) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$l3 = ($l1 + 8) & 0xFFFFFFFF;
f2580(($l2 + 24) & 0xFFFFFFFF, $l3);
$t8 = $l2 + 28; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 24; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
$l6 = ($l1 + 44) & 0xFFFFFFFF;
f2580(($l2 + 16) & 0xFFFFFFFF, $l6);
$t10 = $l2 + 20; if ($t10 + 4 > $__hbN) __oob($t10);
$l7 = unpack('V', $__hbM, $t10)[1];
$t11 = $l2 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l8 = unpack('V', $__hbM, $t11)[1];
f1746($l0, $l3);
do {
do {
do {
$t12 = ($l5 !== $l8);
if ($t12) { break 1; }
$t13 = ($l4 === $l7);
if ($t13) { break 2; }
} while (false);
f1746($l0, $l6);
break 2;
} while (false);
f2580(($l2 + 8) & 0xFFFFFFFF, $l3);
$t14 = $l2 + 8; if ($t14 + 8 > $__hbN) __oob($t14);
$l9 = unpack('P', $__hbM, $t14)[1];
$t15 = f2581($l6);
$t16 = $t15; $t17 = $l9; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
} while (false);
do {
$t18 = $l1 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$l3 = unpack('V', $__hbM, $t18)[1];
$t19 = ($l3 === 0);
if ($t19) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t20 = $l0 + 8; if ($t20 + 4 > $__hbN) __oob($t20);
$l3 = ($l3 - (unpack('V', $__hbM, $t20)[1])) & 0xFFFFFFFF;
$t21 = $l0 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ($l3 < (unpack('V', $__hbM, $t21)[1]));
if ($t22) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t23 = $l0 + 16; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l1; $t25 = ((unpack('V', $__hbM, $t23)[1]) + $l3) & 0xFFFFFFFF; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1716($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = __mul32((unpack('V', $__hbM, $t8)[1]), 80);
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
f1729($l0, $l3);
$l2 = ($l2 + 4294967216) & 0xFFFFFFFF;
$l3 = ($l3 + 80) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l3; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1717($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2836(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 8, 8);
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

function f1718($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = __mul32((unpack('V', $__hbM, $t0)[1]), 52);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f1720($l0, $l1);
$l2 = ($l2 + 4294967244) & 0xFFFFFFFF;
$l1 = ($l1 + 52) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f1719($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === 0);
if ($t2) { break 2; }
f1648($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1720($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1721($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1647($l0, $l2);
} while (false);
f1722($l0, ($l1 + 12) & 0xFFFFFFFF);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1722($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f1642($l0, $l1);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f1723($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1614($l0, ($l1 + 8) & 0xFFFFFFFF);
f1692($l0, ($l1 + 24) & 0xFFFFFFFF);
$t8 = $l1 + 32; if ($t8 + 4 > $__hbN) __oob($t8);
f1672($l0, unpack('V', $__hbM, $t8)[1], $l0);
do {
$t9 = $l1 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t11 = $l0 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = ($l2 - (unpack('V', $__hbM, $t11)[1])) & 0xFFFFFFFF;
$t12 = $l0 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ($l2 < (unpack('V', $__hbM, $t12)[1]));
if ($t13) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t14 = $l0 + 16; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l1; $t16 = ((unpack('V', $__hbM, $t14)[1]) + $l2) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
}

function f1724($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1614($l0, ($l1 + 8) & 0xFFFFFFFF);
f1692($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t8 = $l1 + 32; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1637($l0, $l2);
} while (false);
do {
$t10 = $l1 + 36; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) === 255);
if ($t11) { break 1; }
f1617($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = ($l2 - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l2 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1; $t19 = ((unpack('V', $__hbM, $t17)[1]) + $l2) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
}

function f1725($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = __mul32((unpack('V', $__hbM, $t8)[1]), 24);
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
f1751($l0, $l3);
$l2 = ($l2 + 4294967272) & 0xFFFFFFFF;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l1 + 24; if ($t11 + 4 > $__hbN) __oob($t11);
f1637($l0, unpack('V', $__hbM, $t11)[1]);
do {
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = ($l2 - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l2 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l3; $t19 = ((unpack('V', $__hbM, $t17)[1]) + $l2) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
}

function f1726($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1752($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1618($l0, $l2);
} while (false);
$t10 = $l1 + 24; if ($t10 + 4 > $__hbN) __oob($t10);
$l3 = ((unpack('V', $__hbM, $t10)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t11 = $l1 + 20; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
while (true) {
do {
do {
$t12 = ($l3 === 0);
if ($t12) { break 1; }
$t13 = $l2 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l4 = unpack('V', $__hbM, $t13)[1];
do {
$t14 = $l2; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = ((ord($__hbM[$t14])) !== 1);
if ($t15) { break 1; }
f1646($l0, $l4);
break 3;
} while (false);
f1735($l0, $l4);
break 2;
} while (false);
do {
$t16 = $l1 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = unpack('V', $__hbM, $t16)[1];
$t17 = ($l2 === 0);
if ($t17) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t18 = $l0 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$l2 = ($l2 - (unpack('V', $__hbM, $t18)[1])) & 0xFFFFFFFF;
$t19 = $l0 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ($l2 < (unpack('V', $__hbM, $t19)[1]));
if ($t20) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t21 = $l0 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l3; $t23 = ((unpack('V', $__hbM, $t21)[1]) + $l2) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
return;
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1727($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1752($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1728($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 255);
if ($t9) { break 1; }
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
f1719($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1729($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$l2 = ($l1 + 12) & 0xFFFFFFFF;
do {
do {
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) !== 1);
if ($t9) { break 1; }
f1615($l0, $l2);
break 2;
} while (false);
f1615($l0, $l2);
} while (false);
f1615($l0, ($l1 + 44) & 0xFFFFFFFF);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1730($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 16; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 255);
if ($t9) { break 1; }
f1731($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t10 = $l1 + 32; if ($t10 + 4 > $__hbN) __oob($t10);
f1649($l0, unpack('V', $__hbM, $t10)[1]);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l1; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1731($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1734($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1637($l0, $l2);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1732($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = __mul32((unpack('V', $__hbM, $t8)[1]), 28);
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
f1733($l0, $l3);
$l2 = ($l2 + 4294967268) & 0xFFFFFFFF;
$l3 = ($l3 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l3; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1733($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
do {
do {
do {
do {
$t9 = $l1 + 8; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ord($__hbM[$t9]);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 3; } else { break 1; }
} while (false);
f1615($l0, $l2);
break 3;
} while (false);
f1615($l0, $l2);
break 2;
} while (false);
f1662($l0, $l2);
} while (false);
do {
$t11 = $l1 + 16; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) === 255);
if ($t12) { break 1; }
f1617($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t13 = $l1 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t15 = $l0 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = ($l2 - (unpack('V', $__hbM, $t15)[1])) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ($l2 < (unpack('V', $__hbM, $t16)[1]));
if ($t17) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t18 = $l0 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l1; $t20 = ((unpack('V', $__hbM, $t18)[1]) + $l2) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
}

function f1734($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
do {
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } else { break 1; }
} while (false);
f1615($l0, $l2);
return;
} while (false);
f1712($l0, $l2);
return;
} while (false);
f1713($l0, $l2);
return;
} while (false);
f1714($l0, $l2);
}

function f1735($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
do {
do {
$t9 = $l1 + 8; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ((ord($__hbM[$t9])) !== 1);
if ($t10) { break 1; }
f1736($l0, $l2);
break 2;
} while (false);
f1615($l0, $l2);
} while (false);
do {
$t11 = $l1 + 16; if ($t11 + 1 > $__hbN) __oob($t11);
$l2 = ord($__hbM[$t11]);
$t12 = ($l2 === 255);
if ($t12) { break 1; }
$t13 = $l1 + 20; if ($t13 + 4 > $__hbN) __oob($t13);
$l3 = unpack('V', $__hbM, $t13)[1];
do {
do {
do {
do {
$t14 = $l2;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 3; } elseif ($t14 === 3) { break 4; } else { break 1; }
} while (false);
f1615($l0, $l3);
break 4;
} while (false);
f1645($l0, $l3);
break 3;
} while (false);
f1643($l0, $l3);
break 2;
} while (false);
f1644($l0, $l3);
} while (false);
do {
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = ($l2 - (unpack('V', $__hbM, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l2 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t20 = $l0 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l1; $t22 = ((unpack('V', $__hbM, $t20)[1]) + $l2) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
}

function f1736($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
f1615($l0, ($l1 + 28) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1737($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 36; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 255);
if ($t9) { break 1; }
f1621($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l1 + 44; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) === 255);
if ($t11) { break 1; }
f1621($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = ($l2 - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l2 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1; $t19 = ((unpack('V', $__hbM, $t17)[1]) + $l2) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
}

function f1738($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = $l2;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 4; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 4; } elseif ($t1 === 10) { break 4; } elseif ($t1 === 11) { break 4; } elseif ($t1 === 12) { break 4; } elseif ($t1 === 13) { break 4; } elseif ($t1 === 14) { break 4; } elseif ($t1 === 15) { break 4; } elseif ($t1 === 16) { break 4; } elseif ($t1 === 17) { break 4; } elseif ($t1 === 18) { break 4; } elseif ($t1 === 19) { break 4; } elseif ($t1 === 20) { break 4; } elseif ($t1 === 21) { break 4; } elseif ($t1 === 22) { break 4; } elseif ($t1 === 23) { break 4; } elseif ($t1 === 24) { break 4; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 4; } elseif ($t1 === 27) { break 4; } elseif ($t1 === 28) { break 4; } elseif ($t1 === 29) { break 4; } elseif ($t1 === 30) { break 4; } elseif ($t1 === 31) { break 4; } elseif ($t1 === 32) { break 4; } elseif ($t1 === 33) { break 4; } elseif ($t1 === 34) { break 4; } elseif ($t1 === 35) { break 4; } elseif ($t1 === 36) { break 4; } elseif ($t1 === 37) { break 4; } elseif ($t1 === 38) { break 1; } elseif ($t1 === 39) { break 1; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 1; } elseif ($t1 === 49) { break 1; } elseif ($t1 === 50) { break 1; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 2; } elseif ($t1 === 65) { break 3; } else { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
f1637($l0, unpack('V', $__hbM, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
f1637($l0, unpack('V', $__hbM, $t3)[1]);
return;
} while (false);
do {
do {
$t4 = $l2;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 2; } elseif ($t4 === 4) { break 2; } elseif ($t4 === 5) { break 2; } elseif ($t4 === 6) { break 2; } elseif ($t4 === 7) { break 2; } elseif ($t4 === 8) { break 2; } elseif ($t4 === 9) { break 2; } elseif ($t4 === 10) { break 2; } elseif ($t4 === 11) { break 2; } elseif ($t4 === 12) { break 2; } elseif ($t4 === 13) { break 2; } elseif ($t4 === 14) { break 2; } elseif ($t4 === 15) { break 2; } elseif ($t4 === 16) { break 2; } elseif ($t4 === 17) { break 2; } elseif ($t4 === 18) { break 2; } elseif ($t4 === 19) { break 2; } elseif ($t4 === 20) { break 2; } elseif ($t4 === 21) { break 2; } elseif ($t4 === 22) { break 2; } elseif ($t4 === 23) { break 2; } elseif ($t4 === 24) { break 2; } elseif ($t4 === 25) { break 1; } elseif ($t4 === 26) { break 2; } elseif ($t4 === 27) { break 2; } elseif ($t4 === 28) { break 2; } elseif ($t4 === 29) { break 2; } elseif ($t4 === 30) { break 2; } elseif ($t4 === 31) { break 2; } elseif ($t4 === 32) { break 2; } elseif ($t4 === 33) { break 2; } elseif ($t4 === 34) { break 2; } elseif ($t4 === 35) { break 2; } elseif ($t4 === 36) { break 2; } elseif ($t4 === 37) { break 2; } else { break 1; }
} while (false);
f2988(1100132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1621($l0, $l1);
}

function f1739($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 1; }
} while (false);
f1615($l0, $l2);
return;
} while (false);
f1749($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
}

function f1740($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f1621($l0, $l1);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f1741($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
do {
do {
$t3 = $l1; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) !== 64);
if ($t4) { break 1; }
$t5 = (($l1 + 4) & 0xFFFFFFFF); if ($t5 + 4 > $__hbN) __oob($t5);
f1646($l0, unpack('V', $__hbM, $t5)[1]);
break 2;
} while (false);
f1617($l0, $l1);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f1742($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = ($l3 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l3) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
do {
do {
$t8 = $l1 + 28; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 0);
if ($t9) { break 1; }
$t10 = $l1 + 8; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) !== 64);
if ($t11) { break 1; }
do {
do {
$t12 = $l1 + 16; if ($t12 + 1 > $__hbN) __oob($t12);
$l3 = ord($__hbM[$t12]);
$t13 = $l3;
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 4; } elseif ($t13 === 2) { break 4; } elseif ($t13 === 3) { break 2; } else { break 4; }
} while (false);
$t14 = $l1 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l3 = unpack('V', $__hbM, $t14)[1];
f1615($l0, $l3);
$t15 = $l1 + 20; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l3; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = (unpack('V', $__hbM, $t15)[1]); $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
break 4;
} while (false);
$t19 = $l1 + 20; if ($t19 + 4 > $__hbN) __oob($t19);
$l3 = unpack('V', $__hbM, $t19)[1];
f1714($l0, $l3);
f2577(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t20 = $l1 + 12; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l2 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = (unpack('V', $__hbM, $t20)[1]); $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
break 3;
} while (false);
$t24 = $l1 + 16; if ($t24 + 1 > $__hbN) __oob($t24);
$l3 = ord($__hbM[$t24]);
} while (false);
f1692($l0, ($l1 + 8) & 0xFFFFFFFF);
$t25 = $l1 + 20; if ($t25 + 4 > $__hbN) __oob($t25);
$l4 = unpack('V', $__hbM, $t25)[1];
do {
do {
do {
do {
$t26 = $l3 & 255;
if ($t26 === 0) { break 1; } elseif ($t26 === 1) { break 2; } elseif ($t26 === 2) { break 3; } elseif ($t26 === 3) { break 4; } else { break 1; }
} while (false);
f1615($l0, $l4);
break 4;
} while (false);
f1712($l0, $l4);
break 3;
} while (false);
f1713($l0, $l4);
break 2;
} while (false);
f1714($l0, $l4);
} while (false);
do {
$t27 = $l1 + 4; if ($t27 + 4 > $__hbN) __oob($t27);
$l3 = unpack('V', $__hbM, $t27)[1];
$t28 = ($l3 === 0);
if ($t28) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t29 = $l0 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$l3 = ($l3 - (unpack('V', $__hbM, $t29)[1])) & 0xFFFFFFFF;
$t30 = $l0 + 12; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = ($l3 < (unpack('V', $__hbM, $t30)[1]));
if ($t31) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t32 = $l0 + 16; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l1; $t34 = ((unpack('V', $__hbM, $t32)[1]) + $l3) & 0xFFFFFFFF; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1743($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) !== 1);
if ($t2) { break 1; }
f1766($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
}

