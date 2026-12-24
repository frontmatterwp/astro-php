<?php
namespace AstroPHP\Internal\Generated;
function f889($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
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
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$l5 = $l1 & 255;
$t0 = ($l5 + 4294967262) & 0xFFFFFFFF;
if ($t0 === 0) { break 6; } elseif ($t0 === 1) { break 7; } elseif ($t0 === 2) { break 8; } elseif ($t0 === 3) { break 9; } elseif ($t0 === 4) { break 10; } elseif ($t0 === 5) { break 2; } elseif ($t0 === 6) { break 2; } elseif ($t0 === 7) { break 2; } elseif ($t0 === 8) { break 2; } elseif ($t0 === 9) { break 2; } elseif ($t0 === 10) { break 2; } elseif ($t0 === 11) { break 2; } elseif ($t0 === 12) { break 2; } elseif ($t0 === 13) { break 2; } elseif ($t0 === 14) { break 11; } elseif ($t0 === 15) { break 11; } elseif ($t0 === 16) { break 11; } else { break 1; }
} while (false);
$t1 = ($l5 === 7);
if ($t1) { break 2; }
$t2 = ($l5 === 24);
if ($t2) { break 3; }
} while (false);
$t3 = $l4 + 76; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 72; $t6 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
f2577(($l4 + 8) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t7 = $l4 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l4 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = f945(unpack('V', $__astroPHP_M, $t7)[1], unpack('V', $__astroPHP_M, $t8)[1]);
f279($l4, $l3, $t9);
$t10 = $l4 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l1 = ord($__astroPHP_M[$t11]);
break 14;
} while (false);
$l1 = 0;
break 13;
} while (false);
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l1 = ord($__astroPHP_M[$t12]);
$t13 = ($l1 === 10);
if ($t13) { break 8; }
$t14 = ($l1 === 23);
if ($t14) { break 8; }
$t15 = $l2 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l2 = unpack('V', $__astroPHP_M, $t15)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = f2556(($l2 + 8) & 0xFFFFFFFF);
$t17 = $t16; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l1 = ord($__astroPHP_M[$t17]);
$t18 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t18) { break 7; }
$t19 = ($l1 === 7);
if ($t19) { break 7; }
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = f945(unpack('V', $__astroPHP_M, $t20)[1], unpack('V', $__astroPHP_M, $t21)[1]);
f279(($l4 + 24) & 0xFFFFFFFF, $l3, $t22);
$t23 = $l4 + 28; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l2 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l4 + 24; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l1 = ord($__astroPHP_M[$t24]);
break 10;
} while (false);
$t25 = f2556(($l2 + 8) & 0xFFFFFFFF);
$t26 = $t25; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l1 = ord($__astroPHP_M[$t26]);
$t27 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t27) { break 7; }
$t28 = ($l1 === 7);
if ($t28) { break 7; }
$t29 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l2 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = f945(unpack('V', $__astroPHP_M, $t29)[1], unpack('V', $__astroPHP_M, $t30)[1]);
f279(($l4 + 32) & 0xFFFFFFFF, $l3, $t31);
$t32 = $l4 + 36; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l2 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l4 + 32; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$l1 = ord($__astroPHP_M[$t33]);
break 9;
} while (false);
$t34 = f2556(($l2 + 16) & 0xFFFFFFFF);
$t35 = $t34; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l1 = ord($__astroPHP_M[$t35]);
$t36 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t36) { break 7; }
$t37 = ($l1 === 7);
if ($t37) { break 7; }
$t38 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l2 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = f945(unpack('V', $__astroPHP_M, $t38)[1], unpack('V', $__astroPHP_M, $t39)[1]);
f279(($l4 + 40) & 0xFFFFFFFF, $l3, $t40);
$t41 = $l4 + 44; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l2 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l4 + 40; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$l1 = ord($__astroPHP_M[$t42]);
break 8;
} while (false);
$l1 = 3;
$t43 = f2556(($l2 + 8) & 0xFFFFFFFF);
$t44 = $t43; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$l5 = ord($__astroPHP_M[$t44]);
$t45 = ((($l5 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t45) { break 7; }
$t46 = ($l5 === 7);
if ($t46) { break 7; }
$t47 = $l2; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l2 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = f945(unpack('V', $__astroPHP_M, $t47)[1], unpack('V', $__astroPHP_M, $t48)[1]);
f279(($l4 + 48) & 0xFFFFFFFF, $l3, $t49);
$t50 = $l4 + 52; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l2 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l4 + 48; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$l1 = ord($__astroPHP_M[$t51]);
break 7;
} while (false);
$t52 = $l2; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l2 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = f1411(unpack('V', $__astroPHP_M, $t52)[1], unpack('V', $__astroPHP_M, $t53)[1]);
f279(($l4 + 56) & 0xFFFFFFFF, $l3, $t54);
$t55 = $l4 + 60; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l2 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l4 + 56; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$l1 = ord($__astroPHP_M[$t56]);
break 6;
} while (false);
f887(($l4 + 64) & 0xFFFFFFFF, $l1, $l2);
$t57 = $l4 + 68; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l2 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l4 + 64; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$l1 = ord($__astroPHP_M[$t58]);
break 5;
} while (false);
$t59 = $l2; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l2 + 4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = f945(unpack('V', $__astroPHP_M, $t59)[1], unpack('V', $__astroPHP_M, $t60)[1]);
f279(($l4 + 16) & 0xFFFFFFFF, $l3, $t61);
$t62 = $l4 + 20; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l2 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l4 + 16; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$l1 = ord($__astroPHP_M[$t63]);
break 4;
} while (false);
$l1 = 1;
break 3;
} while (false);
$l1 = 2;
break 2;
} while (false);
$l1 = 4;
} while (false);
$t64 = $l0; $t65 = $l1; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$t66 = $l0 + 4; $t67 = $l2; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f890($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
$t0 = $l1 + 540; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = f2792(unpack('V', $__astroPHP_M, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
f337($l1);
$t4 = $l1 + 296; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l4 = ord($__astroPHP_M[$t4]);
$t5 = ($l4 === 130);
if ($t5) { break 2; }
do {
$t6 = ($l4 === 166);
if ($t6) { break 1; }
$t7 = (((($l4 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t7) { break 1; }
$t8 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t8) { break 1; }
f250(($l2 + 8) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l4 = ord($__astroPHP_M[$t10]);
break 4;
} while (false);
$l4 = 32;
$t11 = f1345($l1, $l3, 0);
$l1 = $t11;
break 3;
} while (false);
f1359($l2, $l1);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l4 = ord($__astroPHP_M[$t13]);
break 2;
} while (false);
$l4 = 33;
$t14 = f1350($l1, $l3, 0);
$l1 = $t14;
} while (false);
$t15 = $l0; $t16 = $l4; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l0 + 4; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f891($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = unpack('P', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l3 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = f353($l3);
$t3 = $t2;
if ($t3) { break 1; }
do {
$t4 = f892($l3);
$t5 = $t4;
if ($t5) { break 1; }
f255($l0, $l1);
break 3;
} while (false);
f295($l2, $l3);
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = f893(($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t7)[1]);
f277($l0, $l1, $t8);
break 2;
} while (false);
$t9 = $l1 + 553; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
f836($l1, $l3, ord($__astroPHP_M[$t9]));
f863(($l2 + 12) & 0xFFFFFFFF, $l1, 4);
$t10 = $l0 + 20; $t11 = 4294967295; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l2 + 20; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l2 + 28; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 16; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f892($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l1 = 0;
do {
do {
$t0 = (($l0 & 255) + 4294967291) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 1; } elseif ($t0 === 3) { break 1; } elseif ($t0 === 4) { break 1; } elseif ($t0 === 5) { break 1; } elseif ($t0 === 6) { break 1; } elseif ($t0 === 7) { break 1; } elseif ($t0 === 8) { break 1; } elseif ($t0 === 9) { break 1; } elseif ($t0 === 10) { break 1; } elseif ($t0 === 11) { break 1; } elseif ($t0 === 12) { break 1; } elseif ($t0 === 13) { break 1; } elseif ($t0 === 14) { break 1; } elseif ($t0 === 15) { break 1; } elseif ($t0 === 16) { break 1; } elseif ($t0 === 17) { break 1; } elseif ($t0 === 18) { break 1; } elseif ($t0 === 19) { break 1; } elseif ($t0 === 20) { break 1; } elseif ($t0 === 21) { break 1; } elseif ($t0 === 22) { break 1; } elseif ($t0 === 23) { break 1; } elseif ($t0 === 24) { break 1; } elseif ($t0 === 25) { break 1; } elseif ($t0 === 26) { break 1; } elseif ($t0 === 27) { break 1; } elseif ($t0 === 28) { break 1; } elseif ($t0 === 29) { break 1; } elseif ($t0 === 30) { break 1; } elseif ($t0 === 31) { break 1; } elseif ($t0 === 32) { break 1; } elseif ($t0 === 33) { break 1; } elseif ($t0 === 34) { break 2; } elseif ($t0 === 35) { break 2; } elseif ($t0 === 36) { break 2; } elseif ($t0 === 37) { break 2; } elseif ($t0 === 38) { break 2; } elseif ($t0 === 39) { break 2; } elseif ($t0 === 40) { break 2; } elseif ($t0 === 41) { break 2; } elseif ($t0 === 42) { break 2; } elseif ($t0 === 43) { break 2; } elseif ($t0 === 44) { break 2; } elseif ($t0 === 45) { break 2; } elseif ($t0 === 46) { break 2; } elseif ($t0 === 47) { break 2; } elseif ($t0 === 48) { break 2; } elseif ($t0 === 49) { break 2; } elseif ($t0 === 50) { break 2; } elseif ($t0 === 51) { break 2; } elseif ($t0 === 52) { break 2; } elseif ($t0 === 53) { break 2; } elseif ($t0 === 54) { break 2; } elseif ($t0 === 55) { break 2; } elseif ($t0 === 56) { break 2; } elseif ($t0 === 57) { break 2; } elseif ($t0 === 58) { break 2; } elseif ($t0 === 59) { break 2; } elseif ($t0 === 60) { break 2; } elseif ($t0 === 61) { break 2; } elseif ($t0 === 62) { break 2; } elseif ($t0 === 63) { break 2; } elseif ($t0 === 64) { break 2; } elseif ($t0 === 65) { break 2; } elseif ($t0 === 66) { break 2; } elseif ($t0 === 67) { break 2; } elseif ($t0 === 68) { break 2; } elseif ($t0 === 69) { break 2; } elseif ($t0 === 70) { break 2; } elseif ($t0 === 71) { break 2; } elseif ($t0 === 72) { break 2; } elseif ($t0 === 73) { break 2; } elseif ($t0 === 74) { break 2; } elseif ($t0 === 75) { break 2; } elseif ($t0 === 76) { break 2; } elseif ($t0 === 77) { break 2; } elseif ($t0 === 78) { break 2; } elseif ($t0 === 79) { break 2; } elseif ($t0 === 80) { break 2; } elseif ($t0 === 81) { break 2; } elseif ($t0 === 82) { break 2; } elseif ($t0 === 83) { break 1; } elseif ($t0 === 84) { break 1; } elseif ($t0 === 85) { break 1; } elseif ($t0 === 86) { break 1; } else { break 2; }
} while (false);
$l1 = 1;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f893($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 8; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 4; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 28; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 24; $t7 = ($l4 + 4) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l4 + 12) & 0xFFFFFFFF, 1060326, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f2632(($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l0, $l1);
$l3 = $t9;
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f894($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = ((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF);
$l4 = $l3 & 255;
$t1 = ($l4 + 4294967140) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 3; } else { break 1; }
} while (false);
do {
do {
$t2 = ($l4 + 4294967207) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 2; } else { break 5; }
} while (false);
f865(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
do {
$t3 = $l1 + 544; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l1 < 16);
if ($t6) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t7 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l1 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l4 + 16; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l3, 4, 16);
$l1 = $t11;
$t12 = ($l1 === 0);
if ($t12) { break 6; }
} while (false);
$t13 = $l2 + 24; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 8; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l1; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$l4 = 0;
break 6;
} while (false);
$t19 = $l1 + 288; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l5 = unpack('P', $__astroPHP_M, $t19)[1];
f337($l1);
do {
do {
$t20 = $l1 + 544; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l3 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l4 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l4 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l1 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l1 < 12);
if ($t23) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t24 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l1 < (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
$t26 = $l4 + 16; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 2;
} while (false);
$t28 = f2853($l3, 4, 12);
$l1 = $t28;
$t29 = ($l1 === 0);
if ($t29) { break 5; }
} while (false);
$t30 = $l1 + 8; $t31 = 4294967295; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1; $t33 = $l5; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$l4 = 1;
break 5;
} while (false);
f847(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
do {
$t34 = $l1 + 544; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l3 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l4 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l4 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l1 < 32);
if ($t37) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t38 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ($l1 < (unpack('V', $__astroPHP_M, $t38)[1]));
if ($t39) { break 1; }
$t40 = $l4 + 16; $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 2;
} while (false);
$t42 = f2853($l3, 4, 32);
$l1 = $t42;
$t43 = ($l1 === 0);
if ($t43) { break 4; }
} while (false);
$t44 = $l2 + 40; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l1 + 24; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l2 + 32; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 16; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l2 + 24; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 8; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l2 + 16; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l1; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$l4 = 3;
break 4;
} while (false);
f380(($l2 + 16) & 0xFFFFFFFF, $l1);
$t56 = f382($l1, ($l2 + 16) & 0xFFFFFFFF);
$l1 = $t56;
$l4 = 5;
break 3;
} while (false);
do {
$t57 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t57) { break 1; }
f250(($l2 + 8) & 0xFFFFFFFF, $l1);
$t58 = $l2 + 12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l1 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l2 + 8; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$l4 = ord($__astroPHP_M[$t59]);
break 3;
} while (false);
f849(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
do {
$t60 = $l1 + 544; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l3 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = $l3 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l4 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l4 + 16; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l1 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = ($l1 < 32);
if ($t63) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967288;
$t64 = $l4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ($l1 < (unpack('V', $__astroPHP_M, $t64)[1]));
if ($t65) { break 1; }
$t66 = $l4 + 16; $t67 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = f2853($l3, 8, 32);
$l1 = $t68;
$t69 = ($l1 === 0);
if ($t69) { break 2; }
} while (false);
$t70 = $l2 + 40; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$t71 = $l1 + 24; $t72 = unpack('P', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l2 + 32; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l1 + 16; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l2 + 24; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l1 + 8; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l2 + 16; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
$t80 = $l1; $t81 = unpack('P', $__astroPHP_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
$l4 = 2;
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t82 = $l0; $t83 = $l4; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$t84 = $l0 + 4; $t85 = $l1; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f895($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = ($l2 !== 22);
if ($t1) { break 1; }
$l0 = 1;
break 2;
} while (false);
do {
$t2 = ($l2 !== 39);
if ($t2) { break 1; }
f764($l1, $l0);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l3 = unpack('P', $__astroPHP_M, $t3)[1];
$l0 = ((int)((((($l3 & 0xFFFFFFFF)) & 255) === 22))) & ((int)((($l3 & 256) === 0)));
break 2;
} while (false);
$l0 = 0;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f896($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f915(($l2 + 4) & 0xFFFFFFFF, $l1);
$t0 = f426($l1, ($l2 + 4) & 0xFFFFFFFF);
$t1 = $l0 + 4; $t2 = $t0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 7; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f897($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f988($l1, $l2, 1, $l3, $l4);
$t1 = $l0 + 4; $t2 = $t0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 17; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f898($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
f856(($l2 + 48) & 0xFFFFFFFF, $l1, 24);
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
$t2 = ($l4 === 101);
if ($t2) { break 1; }
$t3 = ($l4 === 110);
if ($t3) { break 2; }
f250($l2, $l1);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l3 = ord($__astroPHP_M[$t5]);
break 7;
} while (false);
f337($l1);
$t6 = $l1 + 296; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) + 4294967254) & 0xFFFFFFFF;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 2; } elseif ($t7 === 2) { break 2; } elseif ($t7 === 3) { break 2; } elseif ($t7 === 4) { break 2; } elseif ($t7 === 5) { break 4; } elseif ($t7 === 6) { break 5; } else { break 2; }
} while (false);
f907(($l2 + 40) & 0xFFFFFFFF, $l1, $l3, 2);
$t8 = $l2 + 44; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 40; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l3 = ord($__astroPHP_M[$t9]);
break 5;
} while (false);
f337($l1);
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = f908($l3, unpack('V', $__astroPHP_M, $t10)[1]);
f271(($l2 + 8) & 0xFFFFFFFF, $l1, $t11);
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l3 = ord($__astroPHP_M[$t13]);
break 4;
} while (false);
f856(($l2 + 72) & 0xFFFFFFFF, $l1, 42);
$t14 = $l1 + 548; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
f730(($l1 + 360) & 0xFFFFFFFF, $l3, $l4);
$t15 = $l1 + 544; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
f822(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t15)[1], $l3, $l4, ($l2 + 48) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$t16 = $l2 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
$l3 = 8;
break 3;
} while (false);
f337($l1);
f907(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, 0);
$t17 = $l2 + 28; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 24; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l3 = ord($__astroPHP_M[$t18]);
break 2;
} while (false);
f337($l1);
f907(($l2 + 32) & 0xFFFFFFFF, $l1, $l3, 1);
$t19 = $l2 + 36; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l2 + 32; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l3 = ord($__astroPHP_M[$t20]);
} while (false);
$t21 = $l0 + 4; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = $l3; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f899($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = unpack('P', $__astroPHP_M, $t0)[1];
f283($l0, 109);
$t1 = $l0 + 553; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l2 = ord($__astroPHP_M[$t1]);
$t2 = $l0 + 553; $t3 = $l2 | 1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l3 = ($l4 & 0xFFFFFFFF);
f320(($l1 + 12) & 0xFFFFFFFF, $l0, 132, 100, $l3, ((__shru64($l4, 32)) & 0xFFFFFFFF));
$t4 = $l0 + 553; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
do {
$t6 = $l1 + 28; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== 1);
if ($t7) { break 1; }
$t8 = $l1 + 32; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 548; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
f871(($l1 + 36) & 0xFFFFFFFF, ($l0 + 268) & 0xFFFFFFFF, $l3, unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1]);
} while (false);
f283($l0, 132);
$t10 = $l0 + 544; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 548; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = f821(unpack('V', $__astroPHP_M, $t10)[1], $l3, unpack('V', $__astroPHP_M, $t11)[1], ($l1 + 12) & 0xFFFFFFFF);
$l0 = $t12;
$__astroPHP_G0 = ($l1 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f900($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 207; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l9 = unpack('P', $__astroPHP_M, $t1)[1];
f337($l1);
$t2 = $l1 + 553; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
$t3 = $l1 + 553; $t4 = ($l4 & 238) | 1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
$t5 = $l1 + 288; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$l6 = ($l9 & 0xFFFFFFFF);
f315(($l2 + 24) & 0xFFFFFFFF, $l1, 133, 100, $l6, ((__shru64($l9, 32)) & 0xFFFFFFFF));
$t6 = $l1 + 553; $t7 = $l4; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
do {
do {
do {
$t8 = $l2 + 40; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l2 + 44; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 548; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = f939(1065743, 25, unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1]);
$l4 = $t12;
break 2;
} while (false);
do {
do {
$t13 = $l2 + 28; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l4 === 0);
if ($t14) { break 1; }
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
f283($l1, 133);
do {
$t16 = ($l4 === 1);
if ($t16) { break 1; }
$t17 = $l1 + 544; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
f815(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t17)[1], $l5, $l7, ($l2 + 24) & 0xFFFFFFFF);
$l4 = 25;
$t18 = $l2 + 20; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
break 3;
} while (false);
f713(($l2 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 0);
$l4 = 11;
$t19 = $l2 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
do {
do {
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l7 = ord($__astroPHP_M[$t20]);
$t21 = ($l7 === 11);
if ($t21) { break 1; }
$l4 = 19;
$t22 = ($l7 === 19);
if ($t22) { break 2; }
$l4 = $l7;
break 4;
} while (false);
$t23 = $l5 + 35; $t24 = 1; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$t25 = (($l3 & 1) === 0);
if ($t25) { break 3; }
$t26 = $l5 + 34; $t27 = 1; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
break 3;
} while (false);
$t28 = $l5 + 69; $t29 = 1; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$t30 = (($l3 & 1) === 0);
if ($t30) { break 2; }
$t31 = $l5 + 68; $t32 = 1; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
break 2;
} while (false);
f283($l1, 133);
$t33 = $l1 + 548; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = f940($l6, unpack('V', $__astroPHP_M, $t33)[1]);
$l4 = $t34;
break 2;
} while (false);
do {
$t35 = $l1 + 358; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = ord($__astroPHP_M[$t35]);
if ($t36) { break 1; }
$l1 = $l5;
break 3;
} while (false);
$t37 = $l1 + 548; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l3 = unpack('V', $__astroPHP_M, $t37)[1];
do {
do {
do {
$t38 = $l1 + 544; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l8 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l8 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l7 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l7 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l1 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l1 < 20);
if ($t41) { break 1; }
$l1 = (($l1 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t42 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l1 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l7 + 16; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = f2853($l8, 4, 20);
$l1 = $t46;
$t47 = ($l1 === 0);
if ($t47) { break 2; }
} while (false);
$t48 = $l1 + 16; $t49 = 4294967295; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 12; $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 8; $t53 = $l4; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$t54 = $l1 + 4; $t55 = $l3; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$l4 = 24;
break 3;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f271($l2, $l1, $l4);
$t58 = $l2 + 4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l1 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l2; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$l4 = ord($__astroPHP_M[$t59]);
} while (false);
$t60 = $l0; $t61 = $l4; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$t62 = $l0 + 4; $t63 = $l1; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f901($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f867(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
$t0 = f424($l1, ($l3 + 4) & 0xFFFFFFFF);
$t1 = $l0 + 4; $t2 = $t0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 6; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f902($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = unpack('P', $__astroPHP_M, $t0)[1];
f838(($l2 + 28) & 0xFFFFFFFF, $l1);
f914(($l2 + 44) & 0xFFFFFFFF, $l1, 0, 0);
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 9);
if ($t2) { break 1; }
f250(($l2 + 16) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l3 = ord($__astroPHP_M[$t4]);
break 2;
} while (false);
f897(($l2 + 8) & 0xFFFFFFFF, $l1, ($l4 & 0xFFFFFFFF), ($l2 + 44) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l3 = 17;
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l3; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f903($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l6 = unpack('P', $__astroPHP_M, $t0)[1];
f283($l1, 117);
f864($l2, $l1);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l7 = unpack('P', $__astroPHP_M, $t1)[1];
f283($l1, 110);
$t2 = $l1 + 553; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l3 = ord($__astroPHP_M[$t2]);
$t3 = $l1 + 553; $t4 = ($l3 & 238) | 1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f310(($l2 + 24) & 0xFFFFFFFF, $l1, 133, 100, ($l7 & 0xFFFFFFFF), ((__shru64($l7, 32)) & 0xFFFFFFFF));
$t5 = $l1 + 553; $t6 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
f283($l1, 133);
$t7 = $l1 + 548; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
do {
do {
$t8 = $l1 + 544; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l5 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l3 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l3 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l1 < 52);
if ($t11) { break 1; }
$l1 = (($l1 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t12 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l1 < (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l3 + 16; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
} while (false);
$t16 = f2853($l5, 4, 52);
$l1 = $t16;
$t17 = $l1;
if ($t17) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l1 + 4; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1; $t21 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 8; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 16; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l2 + 16; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l1 + 24; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l2 + 24; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 32; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l2 + 32; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 40; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l1 + 48; $t38 = 4294967295; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0 + 4; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0; $t42 = 39; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f904($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f283($l1, 22);
$t0 = f334($l1, 143);
$l5 = $t0;
f1232($l4, $l1, 4, $l3, $l5);
$t1 = $l4 + 44; $t2 = 0; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l4 + 28; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = f1233($l1, $l2, $l4, $l3, $l5, 4, 0, ($l4 + 28) & 0xFFFFFFFF);
$t6 = $l0 + 4; $t7 = $t5; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = 19; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f905($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$l2 = $l0 & 255;
$t0 = ((($l2 + 4294967207) & 0xFFFFFFFF) < 3);
if ($t0) { break 1; }
$t1 = ((($l2 + 4294967136) & 0xFFFFFFFF) < 2);
if ($t1) { break 1; }
$l1 = (int)((((($l0 + 107) & 0xFFFFFFFF) & 255) < 11));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f906($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l5 = unpack('P', $__astroPHP_M, $t0)[1];
f775(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
f337($l1);
$t3 = f413($l4, $l3);
$l1 = $t3;
$t4 = $l0 + 20; $t5 = 4294967295; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 16; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 12; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 8; $t11 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l5; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f907($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f283($l1, 110);
do {
do {
do {
$t0 = f334($l1, 133);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = $l1 + 553; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
$t3 = $l1 + 553; $t4 = $l5 | 1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f316(($l4 + 24) & 0xFFFFFFFF, $l1);
$l6 = 255;
$l7 = 0;
$t5 = $l4 + 28; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l4 + 24; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l9 = ord($__astroPHP_M[$t6]);
do {
$t7 = f334($l1, 100);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) === 133);
if ($t10) { break 1; }
f316(($l4 + 16) & 0xFFFFFFFF, $l1);
$t11 = $l4 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l4 + 16; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l6 = ord($__astroPHP_M[$t12]);
} while (false);
f352($l1, 100);
do {
$t13 = f334($l1, 133);
$t14 = $t13;
if ($t14) { break 1; }
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = f1055($l2, unpack('V', $__astroPHP_M, $t15)[1]);
f271(($l4 + 8) & 0xFFFFFFFF, $l1, $t16);
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l5 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l1 = ord($__astroPHP_M[$t18]);
break 4;
} while (false);
$t19 = $l1 + 553; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 553; $t21 = ((ord($__astroPHP_M[$t19])) & 254) | ($l5 & 1); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$t22 = $l1 + 548; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l10 = unpack('V', $__astroPHP_M, $t22)[1];
do {
do {
$t23 = $l1 + 544; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l11 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l11 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l12 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l12 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l5 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = ($l5 < 32);
if ($t26) { break 1; }
$l5 = (($l5 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t27 = $l12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l5 < (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
$t29 = $l12 + 16; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$t31 = f2853($l11, 4, 32);
$l5 = $t31;
$t32 = ($l5 === 0);
if ($t32) { break 3; }
} while (false);
$t33 = $l5 + 28; $t34 = $l3; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l5 + 24; $t36 = 4294967295; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l5 + 20; $t38 = $l7; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l5 + 16; $t40 = $l6; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255);
$t41 = $l5 + 12; $t42 = $l8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 8; $t44 = $l9; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$t45 = $l5 + 4; $t46 = $l10; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l5; $t48 = $l2; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
f735(($l1 + 360) & 0xFFFFFFFF, $l5);
$l1 = 20;
break 3;
} while (false);
$t49 = $l1 + 548; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = f1056($l2, unpack('V', $__astroPHP_M, $t49)[1]);
f271($l4, $l1, $t50);
$t51 = $l4 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l5 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l4; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$l1 = ord($__astroPHP_M[$t52]);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = $l0; $t54 = $l1; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
$t55 = $l0 + 4; $t56 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f908($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1068622, 54);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f909($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
$t1 = ($l1 === 11);
if ($t1) { break 1; }
$t2 = ($l1 === 19);
if ($t2) { break 2; }
return;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (unpack('V', $__astroPHP_M, $t3)[1]) + 34; $t5 = 1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
return;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = (unpack('V', $__astroPHP_M, $t6)[1]) + 68; $t8 = 1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f910($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 8; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 4; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5 + 28; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l5 + 24; $t7 = ($l5 + 4) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l5 + 12) & 0xFFFFFFFF, 1049721, ($l5 + 24) & 0xFFFFFFFF);
$t8 = f2632(($l5 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
do {
$t10 = ($l4 === 0);
if ($t10) { break 1; }
$t11 = $l5 + 28; $t12 = 14; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l5 + 24; $t14 = ($l5 + 4) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
f743(($l5 + 12) & 0xFFFFFFFF, 1058569, ($l5 + 24) & 0xFFFFFFFF);
$t15 = f2765($l1, ($l5 + 12) & 0xFFFFFFFF);
$l1 = $t15;
} while (false);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f911($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 8; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 4; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 28; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 24; $t7 = ($l4 + 4) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l4 + 12) & 0xFFFFFFFF, 1049778, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f2632(($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f912($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t0 = $l1 + 312; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1) { break 1; }
f858(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, 1);
$t2 = $l6 + 28; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l6 + 24; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = ord($__astroPHP_M[$t3]);
do {
do {
do {
$t4 = $l1 + 296; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l7 = (((unpack('P', $__astroPHP_M, $t4)[1]) & 0xFFFFFFFF)) & 255;
$l8 = (int)(($l7 === 129));
$t5 = ($l8 === 0);
if ($t5) { break 1; }
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l10 = unpack('P', $__astroPHP_M, $t6)[1];
f337($l1);
$t7 = $l5; $t8 = 1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$l7 = 0;
$t9 = $l1 + 552; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ord($__astroPHP_M[$t9]);
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = ($l7 !== 110);
if ($t11) { break 3; }
$t12 = (($l3 & 255) !== 38);
if ($t12) { break 4; }
$t13 = $l4 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l3 = ord($__astroPHP_M[$t14]);
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
break 5;
} while (false);
$t16 = f373($l1);
$l7 = $t16;
} while (false);
$t17 = $l1 + 296; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l9 = ord($__astroPHP_M[$t17]);
$t18 = (($l9 & 254) === 162);
if ($t18) { break 4; }
$t19 = $l7;
if ($t19) { break 3; }
$t20 = ($l9 === 110);
if ($t20) { break 2; }
$t21 = f913(($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
f271(($l6 + 16) & 0xFFFFFFFF, $l1, $t21);
$t22 = $l6 + 20; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l6 + 16; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l3 = ord($__astroPHP_M[$t23]);
} while (false);
$t24 = $l0; $t25 = $l3; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l0 + 4; $t27 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l7 = 0;
} while (false);
f846(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l8, $l7);
$l3 = 15;
$t28 = $l6 + 12; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
continue 2;
} while (false);
f866($l6, $l1, $l2, $l3, $l4, 1, $l7);
$l3 = 26;
$t29 = $l6 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l4 = unpack('V', $__astroPHP_M, $t29)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f913($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1078173, 30);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1078203, 28);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

