<?php
namespace AstroValidation;
function f2617($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l0 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1) { break 1; }
$l0 = 0;
break 2;
} while (false);
$t2 = f2618(($l0 + 16) & 0xFFFFFFFF, $l1, $l2);
$l5 = $t2;
$t3 = $l3 + 4; $t4 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 12; $t8 = $l0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l6 = __mul64((__shru64($l5, 25)), 72340172838076673);
$t9 = $l0 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
$l2 = $l1 & (($l5 & 0xFFFFFFFF));
$t10 = $l3 + 8; $t11 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; if ($t12 + 4 > $__hbN) __oob($t12);
$l0 = unpack('V', $__hbM, $t12)[1];
$l4 = 0;
while (true) {
$t13 = (($l0 + $l2) & 0xFFFFFFFF); if ($t13 + 8 > $__hbN) __oob($t13);
$l7 = unpack('P', $__hbM, $t13)[1];
$l5 = $l7 ^ $l6;
$l5 = (($l5 ^ -1) & (__add64($l5, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
$t14 = ($l5 === 0);
if ($t14) { break 2; }
$t15 = f2619(($l3 + 8) & 0xFFFFFFFF, ((((((__ctz64($l5)) & 0xFFFFFFFF)) >> (3 & 31)) + $l2) & 0xFFFFFFFF) & $l1);
$t16 = $t15;
if ($t16) { break 3; }
$l5 = (__add64($l5, -1)) & $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = ((($l7 & ($l7 << (1 & 63))) & -9187201950435737472) === 0);
if ($t17) { break 2; }
} while (false);
$l0 = (int)(($l5 !== 0));
break 3;
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l2 = (($l2 + $l4) & 0xFFFFFFFF) & $l1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l0;
}

function f2618($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = f2872($l0);
$t1 = $l3 + 12; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
f2665($l1, $l2, ($l3 + 12) & 0xFFFFFFFF);
$t3 = $l3 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l0 = unpack('V', $__hbM, $t3)[1];
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return ($l0 ^ (__rotl32($l0, 15)));
}

function f2619($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l2 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (unpack('V', $__hbM, $t3)[1]); if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = f2671(unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], ((((unpack('V', $__hbM, $t4)[1]) - (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF);
return $t5;
}

function f2620($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = $l0 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = f2621(($l0 + 16) & 0xFFFFFFFF, $l1);
$l2 = $t2;
$l3 = __mul64((__shru64($l2, 25)), 72340172838076673);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$l6 = $l5 & (($l2 & 0xFFFFFFFF));
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$l0 = unpack('V', $__hbM, $t5)[1];
$l7 = 0;
while (true) {
$t6 = (($l0 + $l6) & 0xFFFFFFFF); if ($t6 + 8 > $__hbN) __oob($t6);
$l4 = unpack('P', $__hbM, $t6)[1];
$l2 = $l4 ^ $l3;
$l2 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472;
while (true) {
do {
do {
$t7 = ($l2 === 0);
if ($t7) { break 1; }
$t8 = (((($l0 - (((((((((__ctz64($l2)) & 0xFFFFFFFF)) >> (3 & 31)) + $l6) & 0xFFFFFFFF) & $l5) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ($l1 !== (unpack('V', $__hbM, $t8)[1]));
if ($t9) { break 2; }
$s0 = 1;
return $s0;
} while (false);
$t10 = (((int)(((($l4 & ($l4 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t10) { break 4; }
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l6 = (($l6 + $l7) & 0xFFFFFFFF) & $l5;
continue 3;
} while (false);
$l2 = (__add64($l2, -1)) & $l2;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 0;
}

function f2621($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f2872($l0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = __mul32((($t0 + (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF), 2480367069);
return ((__rotl32($l1, 15)) ^ $l1);
}

function f2622($l0, $l1, $l2) {
$t0 = f2623($l0, $l1, $l2);
return (int)(($t0 !== 0));
}

function f2623($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f2624(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2);
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return ($l2) ? $l1 : 0;
}

function f2624($l0, $l1, $l2, $l3) {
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
$l4 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 12; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
do {
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l5;
if ($t5) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t6 = $l4 + 72; $t7 = 0; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l4 + 64; $t9 = 0; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l4 + 48; $t11 = 0; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l4 + 24; $t13 = 7816392313619706465; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l4 + 16; $t15 = 8317987319222330741; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l1 + 16; if ($t16 + 8 > $__hbN) __oob($t16);
$l8 = unpack('P', $__hbM, $t16)[1];
$t17 = $l4 + 56; $t18 = $l8; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l4 + 40; $t20 = $l8 ^ 8387220255154660723; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 32; $t22 = $l8 ^ 7237128888997146499; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l4 + 72; $t24 = $l3; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$l7 = $l3 & 4294967288;
$l6 = 0;
do {
while (true) {
$t25 = ($l6 >= $l7);
if ($t25) { break 2; }
$t26 = $l4 + 40; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = (($l2 + $l6) & 0xFFFFFFFF); if ($t27 + 8 > $__hbN) __oob($t27);
$l8 = unpack('P', $__hbM, $t27)[1];
$t28 = $l4 + 40; $t29 = (unpack('P', $__hbM, $t26)[1]) ^ $l8; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
f2625(($l4 + 16) & 0xFFFFFFFF);
$t30 = $l4 + 16; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l4 + 16; $t32 = $l8 ^ (unpack('P', $__hbM, $t30)[1]); if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 4;
do {
do {
$l3 = $l3 & 7;
$t33 = ($l3 >= 4);
if ($t33) { break 1; }
$l8 = 0;
$l7 = 0;
break 2;
} while (false);
$t34 = (($l2 + $l6) & 0xFFFFFFFF); if ($t34 + 4 > $__hbN) __oob($t34);
$l8 = unpack('V', $__hbM, $t34)[1];
} while (false);
do {
$t35 = (($l7 | 1) >= $l3);
if ($t35) { break 1; }
$t36 = (((($l2 + $l7) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF); if ($t36 + 2 > $__hbN) __oob($t36);
$l8 = (((ord($__hbM[$t36]) | (ord($__hbM[$t36 + 1]) << 8))) << (((($l7 << (3 & 31)) & 0xFFFFFFFF)) & 63)) | $l8;
$l7 = $l7 | 2;
} while (false);
do {
$t37 = ($l7 >= $l3);
if ($t37) { break 1; }
$t38 = (((($l2 + $l7) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF); if ($t38 + 1 > $__hbN) __oob($t38);
$l8 = ((ord($__hbM[$t38])) << (((($l7 << (3 & 31)) & 0xFFFFFFFF)) & 63)) | $l8;
} while (false);
$t39 = $l4 + 76; $t40 = $l3; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l4 + 72; if ($t41 + 4 > $__hbN) __oob($t41);
$l9 = unpack('V', $__hbM, $t41)[1];
$t42 = $l4 + 64; $t43 = $l8; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
$l8 = __add64(($l9 << (56 & 63)), $l8);
$t44 = $l4 + 40; if ($t44 + 8 > $__hbN) __oob($t44);
$t45 = $l4 + 40; $t46 = $l8 ^ (unpack('P', $__hbM, $t44)[1]); if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
f2625(($l4 + 16) & 0xFFFFFFFF);
$t47 = $l4 + 16; if ($t47 + 8 > $__hbN) __oob($t47);
$t48 = $l4 + 16; $t49 = (unpack('P', $__hbM, $t47)[1]) ^ $l8; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
$t50 = $l4 + 24; if ($t50 + 8 > $__hbN) __oob($t50);
$t51 = $l4 + 24; $t52 = (unpack('P', $__hbM, $t50)[1]) ^ 238; if ($t51 + 8 > $__hbN) __oob($t51);
__st64($__hbM, $t51, $t52);
f2626(($l4 + 16) & 0xFFFFFFFF);
$t53 = $l4 + 32; if ($t53 + 8 > $__hbN) __oob($t53);
$l8 = unpack('P', $__hbM, $t53)[1];
$t54 = $l4 + 32; $t55 = $l8 ^ 221; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
$t56 = $l4 + 40; if ($t56 + 8 > $__hbN) __oob($t56);
$l9 = unpack('P', $__hbM, $t56)[1];
$t57 = $l4 + 24; if ($t57 + 8 > $__hbN) __oob($t57);
$l10 = unpack('P', $__hbM, $t57)[1];
$t58 = $l4 + 16; if ($t58 + 8 > $__hbN) __oob($t58);
$l11 = unpack('P', $__hbM, $t58)[1];
f2626(($l4 + 16) & 0xFFFFFFFF);
$t59 = $l1 + 12; if ($t59 + 4 > $__hbN) __oob($t59);
$l6 = unpack('V', $__hbM, $t59)[1];
$t60 = ($l6 === 0);
if ($t60) { break 2; }
$t61 = $l1 + 8; if ($t61 + 4 > $__hbN) __oob($t61);
$t62 = $l1; if ($t62 + 4 > $__hbN) __oob($t62);
$l8 = (($l11 ^ $l10) ^ $l9) ^ $l8;
$l2 = ((unpack('V', $__hbM, $t62)[1]) + (((__remu((((__shru64($l8, 32)) & 0xFFFFFFFF)), $l5)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t63 = $l2 + 4; if ($t63 + 4 > $__hbN) __oob($t63);
$t64 = $l4 + 32; if ($t64 + 8 > $__hbN) __oob($t64);
$t65 = $l4 + 16; if ($t65 + 8 > $__hbN) __oob($t65);
$t66 = $l4 + 24; if ($t66 + 8 > $__hbN) __oob($t66);
$t67 = $l4 + 40; if ($t67 + 8 > $__hbN) __oob($t67);
$t68 = $l2; if ($t68 + 4 > $__hbN) __oob($t68);
$l2 = ((unpack('V', $__hbM, $t61)[1]) + (((__remu((((((unpack('V', $__hbM, $t63)[1]) + ((((((unpack('P', $__hbM, $t64)[1]) ^ (unpack('P', $__hbM, $t65)[1])) ^ (unpack('P', $__hbM, $t66)[1])) ^ (unpack('P', $__hbM, $t67)[1])) & 0xFFFFFFFF))) & 0xFFFFFFFF) + (__mul32((unpack('V', $__hbM, $t68)[1]), (($l8 & 0xFFFFFFFF))))) & 0xFFFFFFFF), $l6)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t69 = $l2; if ($t69 + 8 > $__hbN) __oob($t69);
$t70 = $l4 + 16; $t71 = unpack('P', $__hbM, $t69)[1]; if ($t70 + 8 > $__hbN) __oob($t70);
__st64($__hbM, $t70, $t71);
$t72 = f2627(($l4 + 16) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$l6 = ($t72) ? $l2 : 0;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$t73 = $l0 + 4; $t74 = $l2; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0; $t76 = $l6; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$__hbG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
f2996(1106288);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2625($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l0 + 24; if ($t0 + 8 > $__hbN) __oob($t0);
$l1 = unpack('P', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = __rotl64($l1, 16);
$l1 = __add64($l1, (unpack('P', $__hbM, $t1)[1]));
$l2 = $t2 ^ $l1;
$t3 = $l0 + 16; if ($t3 + 8 > $__hbN) __oob($t3);
$l3 = unpack('P', $__hbM, $t3)[1];
$t4 = $l0; if ($t4 + 8 > $__hbN) __oob($t4);
$l4 = __add64($l3, (unpack('P', $__hbM, $t4)[1]));
$l5 = __add64($l2, (__rotl64($l4, 32)));
$t5 = $l0; $t6 = $l5; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l0 + 24; $t8 = (__rotl64($l2, 21)) ^ $l5; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$l2 = (__rotl64($l3, 13)) ^ $l4;
$l1 = __add64($l1, $l2);
$t9 = $l0 + 16; $t10 = $l1 ^ (__rotl64($l2, 17)); if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l0 + 8; $t12 = __rotl64($l1, 32); if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
}

function f2626($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l0 + 24; if ($t0 + 8 > $__hbN) __oob($t0);
$l1 = unpack('P', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = __rotl64($l1, 16);
$l1 = __add64($l1, (unpack('P', $__hbM, $t1)[1]));
$l2 = $t2 ^ $l1;
$t3 = $l0 + 16; if ($t3 + 8 > $__hbN) __oob($t3);
$l3 = unpack('P', $__hbM, $t3)[1];
$t4 = $l0; if ($t4 + 8 > $__hbN) __oob($t4);
$l4 = __add64($l3, (unpack('P', $__hbM, $t4)[1]));
$t5 = __rotl64($l2, 21);
$l2 = __add64($l2, (__rotl64($l4, 32)));
$l5 = $t5 ^ $l2;
$l3 = (__rotl64($l3, 13)) ^ $l4;
$l1 = __add64($l1, $l3);
$l4 = __add64($l5, (__rotl64($l1, 32)));
$l5 = (__rotl64($l5, 16)) ^ $l4;
$l1 = $l1 ^ (__rotl64($l3, 17));
$l2 = __add64($l2, $l1);
$l3 = __add64($l5, (__rotl64($l2, 32)));
$l5 = (__rotl64($l5, 21)) ^ $l3;
$l1 = (__rotl64($l1, 13)) ^ $l2;
$l2 = __add64($l4, $l1);
$l4 = __add64($l5, (__rotl64($l2, 32)));
$l5 = (__rotl64($l5, 16)) ^ $l4;
$l1 = (__rotl64($l1, 17)) ^ $l2;
$l2 = __add64($l3, $l1);
$l3 = __add64($l5, (__rotl64($l2, 32)));
$t6 = $l0; $t7 = $l3; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0 + 24; $t9 = (__rotl64($l5, 21)) ^ $l3; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$l1 = (__rotl64($l1, 13)) ^ $l2;
$t10 = __rotl64($l1, 17);
$l1 = __add64($l4, $l1);
$t11 = $l0 + 16; $t12 = $t10 ^ $l1; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l0 + 8; $t14 = __rotl64($l1, 32); if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
}

function f2627($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f586(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
return $t4;
}

function f2628($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = f2629(24);
$l4 = $t0;
f2781(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t1 = $l3 + 24; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = $l4 + 16; $t3 = unpack('P', $__hbM, $t1)[1]; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l3 + 16; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l4 + 8; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l3 + 8; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l4; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
f439(($l0 + 12) & 0xFFFFFFFF);
$t10 = $l0 + 20; $t11 = 1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 16; $t13 = $l4; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 12; $t15 = 1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
}

function f2629($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f2648(($l1 + 8) & 0xFFFFFFFF, 4, $l0);
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
f2941(4, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f2630($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l2 + 24; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 20; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 16; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l2 + 28; $t10 = ($l3 + (((unpack('V', $__hbM, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
f2631(($l2 + 4) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
f439(($l0 + 12) & 0xFFFFFFFF);
$t11 = $l2 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l0 + 20; $t13 = unpack('V', $__hbM, $t11)[1]; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 4; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l0 + 12; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
}

function f2631($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
f2536(($l2 + 8) & 0xFFFFFFFF, (((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF) >> (3 & 31), 4, 24);
$t2 = $l2 + 28; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 20; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f2649(($l2 + 20) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2632($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = f2629(88);
$l1 = $t0;
$t1 = $l1 + 84; $t2 = 2; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l1 + 72; $t4 = 4294967294; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 60; $t6 = 4294967294; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 48; $t8 = 4294967294; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 36; $t10 = 4294967294; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 24; $t12 = 4294967294; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 12; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1 + 8; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l1; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
return $l1;
}

function f2633($l0, $l1, $l2) {
global $__hbM, $__hbN;
f2634(($l0 + 24) & 0xFFFFFFFF);
$t0 = $l0 + 32; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 28; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 24; $t5 = 4294967295; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
return $l0;
}

function f2634($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
f2659($l0);
} while (false);
}

function f2635($l0, $l1, $l2, $l3, $l4) {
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
f2636(($l5 + 48) & 0xFFFFFFFF, $l7, 8, (($l3 > $l2)) ? $l3 : $l2, $l4);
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
$t21 = $l5 + 24; $t22 = 34359738376; if ($t21 + 8 > $__hbN) __oob($t21);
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
$l2 = (($l3 ^ 4294967295) << (3 & 31)) & 0xFFFFFFFF;
do {
while (true) {
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967232) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 + 8 > $__hbN) __oob($t29);
$l14 = ((unpack('P', $__hbM, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = ((__ctz64($l14)) & 0xFFFFFFFF);
$t30 = f2637(($l5 + 16) & 0xFFFFFFFF, $l1, (($l12 >> (3 & 31)) + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f2638($l11, $l15);
$l7 = $t31;
$l13 = ((__shru64($l15, 25)) & 0xFFFFFFFF);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$t36 = $l1; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = (((((unpack('V', $__hbM, $t36)[1]) - ($l12 & 120)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF); if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = (($l10 + ((($l7 ^ 4294967295) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l1 + 12; if ($t40 + 4 > $__hbN) __oob($t40);
$l3 = unpack('V', $__hbM, $t40)[1];
$t41 = $l5 + 44; $t42 = $l3; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 40; $t44 = ($l8 - $l3) & 0xFFFFFFFF; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
f454($l1, $l11);
f2639(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f2640($l1, ($l5 + 16) & 0xFFFFFFFF, 1105956, 8);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t45 = $l5 + 4; if ($t45 + 4 > $__hbN) __oob($t45);
$l8 = unpack('V', $__hbM, $t45)[1];
$t46 = $l5; if ($t46 + 4 > $__hbN) __oob($t46);
$l9 = unpack('V', $__hbM, $t46)[1];
} while (false);
$t47 = $l0 + 4; $t48 = $l8; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0; $t50 = $l9; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$__hbG0 = ($l5 + 64) & 0xFFFFFFFF;
}

function f2636($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
f2647(($l5 + 16) & 0xFFFFFFFF, $l5, $l2, 8, $l3, $l4);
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
$l6 = unpack('V', $__hbM, $t12)[1];
do {
$l7 = ($l3 + 9) & 0xFFFFFFFF;
$t13 = ($l7 === 0);
if ($t13) { break 1; }
__fill($__hbM, $l2, 255, $l7);
} while (false);
$t14 = $l0 + 12; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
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

function f2637($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f2668(unpack('V', $__hbM, $t1)[1], ((((unpack('V', $__hbM, $t2)[1]) - (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF);
return $t3;
}

function f2638($l0, $l1) {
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

function f2639($l0) {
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

function f2640($l0, $l1, $l2, $l3) {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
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
$l8 = $l3 & 1;
$l9 = $l3 & 12;
$l10 = $l3 >> (2 & 31);
$l11 = $l3 & 3;
$t8 = $l2 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$l12 = unpack('V', $__hbM, $t8)[1];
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
$l13 = ($l6 + (__mul32($l3, ($l7 ^ 4294967295)))) & 0xFFFFFFFF;
$l14 = ($l13 + $l9) & 0xFFFFFFFF;
while (true) {
global $__hbT;
$t13 = ($__hbT[$l12])($l1, $l0, $l7);
$l19 = $t13;
$t14 = f2638($l0, $l19);
$l2 = $t14;
$t15 = $l0 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l6 = unpack('V', $__hbM, $t15)[1];
$l15 = ($l19 & 0xFFFFFFFF);
$l16 = $l6 & $l15;
$t16 = ((((($l7 - $l16) & 0xFFFFFFFF) ^ (($l2 - $l16) & 0xFFFFFFFF)) & $l6) < 8);
if ($t16) { break 3; }
$t17 = $l0; if ($t17 + 4 > $__hbN) __oob($t17);
$l16 = unpack('V', $__hbM, $t17)[1];
$l17 = ($l16 + $l2) & 0xFFFFFFFF;
$t18 = $l17; if ($t18 + 1 > $__hbN) __oob($t18);
$l18 = ord($__hbM[$t18]);
$l15 = $l15 >> (25 & 31);
$t19 = $l17; $t20 = $l15; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l0; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = (((((unpack('V', $__hbM, $t21)[1]) + ((($l2 + 4294967288) & 0xFFFFFFFF) & $l6)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t23 = $l15; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$l6 = ($l16 + (__mul32($l3, ($l2 ^ 4294967295)))) & 0xFFFFFFFF;
do {
$t24 = ($l18 !== 255);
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
__copy($__hbM, $l6, $l13, $l3);
continue 5;
} while (false);
f2834($l13, $l6, $l10);
$t33 = ($l11 === 0);
if ($t33) { continue 1; }
$l2 = ($l6 + $l9) & 0xFFFFFFFF;
$l6 = 0;
do {
$t34 = ($l11 === 1);
if ($t34) { break 1; }
$t35 = $l14; if ($t35 + 2 > $__hbN) __oob($t35);
$l6 = (ord($__hbM[$t35]) | (ord($__hbM[$t35 + 1]) << 8));
$t36 = $l2; if ($t36 + 2 > $__hbN) __oob($t36);
$t37 = $l14; $t38 = (ord($__hbM[$t36]) | (ord($__hbM[$t36 + 1]) << 8)); if ($t37 + 2 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255);
$t39 = $l2; $t40 = $l6; if ($t39 + 2 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255);
$l6 = 2;
$t41 = ($l8 === 0);
if ($t41) { continue 2; }
} while (false);
$l15 = ($l14 + $l6) & 0xFFFFFFFF;
$t42 = $l15; if ($t42 + 1 > $__hbN) __oob($t42);
$l16 = ord($__hbM[$t42]);
$l6 = ($l2 + $l6) & 0xFFFFFFFF;
$t43 = $l6; if ($t43 + 1 > $__hbN) __oob($t43);
$t44 = $l15; $t45 = ord($__hbM[$t43]); if ($t44 + 1 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255);
$t46 = $l6; $t47 = $l16; if ($t46 + 1 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t48 = $l0 + 4; if ($t48 + 4 > $__hbN) __oob($t48);
$l7 = unpack('V', $__hbM, $t48)[1];
$t49 = $l0 + 12; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = $l0 + 8; $t51 = (((($l7 < 8)) ? $l7 : (__mul32(((($l7 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - (unpack('V', $__hbM, $t49)[1])) & 0xFFFFFFFF; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
return;
} while (false);
$t52 = $l0; if ($t52 + 4 > $__hbN) __oob($t52);
$l2 = $l15 >> (25 & 31);
$t53 = (((unpack('V', $__hbM, $t52)[1]) + $l7) & 0xFFFFFFFF); $t54 = $l2; if ($t53 + 1 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255);
$t55 = $l0; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = (((((unpack('V', $__hbM, $t55)[1]) + ($l6 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t57 = $l2; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t58 = $l7; if ($t58 + 8 > $__hbN) __oob($t58);
$l19 = unpack('P', $__hbM, $t58)[1];
$t59 = $l7; $t60 = __add64(((__shru64(($l19 ^ -1), 7)) & 72340172838076673), ($l19 | 9187201950435737471)); if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f2641($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__hbM, $t0)[1]));
if ($t1) { break 1; }
f2635(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f2642($l0, $l1, $l2, $l3, $l4) {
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
f2636(($l5 + 48) & 0xFFFFFFFF, $l7, 4, (($l3 > $l2)) ? $l3 : $l2, $l4);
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
$t21 = $l5 + 24; $t22 = 34359738372; if ($t21 + 8 > $__hbN) __oob($t21);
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
$l2 = (($l3 ^ 4294967295) << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967264) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 + 8 > $__hbN) __oob($t29);
$l14 = ((unpack('P', $__hbM, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31);
$t30 = f2643(($l5 + 16) & 0xFFFFFFFF, $l1, ($l12 + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f2638($l11, $l15);
$l7 = $t31;
$l13 = ((__shru64($l15, 25)) & 0xFFFFFFFF);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$t36 = $l1; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = (((((unpack('V', $__hbM, $t36)[1]) - (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF); if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = (($l10 + ((($l7 ^ 4294967295) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t39 = unpack('V', $__hbM, $t37)[1]; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l1 + 12; if ($t40 + 4 > $__hbN) __oob($t40);
$l3 = unpack('V', $__hbM, $t40)[1];
$t41 = $l5 + 44; $t42 = $l3; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 40; $t44 = ($l8 - $l3) & 0xFFFFFFFF; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
f454($l1, $l11);
f2639(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f2640($l1, ($l5 + 16) & 0xFFFFFFFF, 1106000, 4);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t45 = $l5 + 4; if ($t45 + 4 > $__hbN) __oob($t45);
$l8 = unpack('V', $__hbM, $t45)[1];
$t46 = $l5; if ($t46 + 4 > $__hbN) __oob($t46);
$l9 = unpack('V', $__hbM, $t46)[1];
} while (false);
$t47 = $l0 + 4; $t48 = $l8; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0; $t50 = $l9; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$__hbG0 = ($l5 + 64) & 0xFFFFFFFF;
}

function f2643($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f2621(unpack('V', $__hbM, $t1)[1], ((((unpack('V', $__hbM, $t2)[1]) - (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF);
return $t3;
}

function f2644($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__hbM, $t0)[1]));
if ($t1) { break 1; }
f2642(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f2645($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = ((unpack('V', $__hbM, $t0)[1]) > $l1);
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l2 = ord($__hbM[$t3]);
$t4 = (($l0 + (($l2) ? 0 : 4)) & 0xFFFFFFFF); if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
do {
$t5 = $l2;
if ($t5) { break 1; }
$s0 = (int)(($l1 <= $l0));
return $s0;
} while (false);
$l2 = (int)(($l1 < $l0));
} while (false);
return $l2;
}

function f2646($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l5 === 0);
if ($t1) { break 1; }
f488(($l4 + 4) & 0xFFFFFFFF, $l2, $l3, ($l5 + 1) & 0xFFFFFFFF);
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l4 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l4 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l4 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
f174(((unpack('V', $__hbM, $t2)[1]) - (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF, unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1]);
} while (false);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f2647($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l6;
f488(($l6 + 36) & 0xFFFFFFFF, $l2, $l3, $l4);
do {
do {
$t0 = $l6 + 36; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l7 === 0);
if ($t1) { break 1; }
$t2 = $l6 + 44; if ($t2 + 4 > $__hbN) __oob($t2);
$l8 = unpack('V', $__hbM, $t2)[1];
$t3 = $l6 + 40; if ($t3 + 4 > $__hbN) __oob($t3);
$l9 = unpack('V', $__hbM, $t3)[1];
f2648(($l6 + 24) & 0xFFFFFFFF, $l7, $l9);
do {
$t4 = $l6 + 24; if ($t4 + 4 > $__hbN) __oob($t4);
$l10 = unpack('V', $__hbM, $t4)[1];
$t5 = $l10;
if ($t5) { break 1; }
f2934(($l6 + 16) & 0xFFFFFFFF, $l5, $l7, $l9);
$t6 = $l6 + 16; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l0 + 4; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l0; $t10 = 0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
break 3;
} while (false);
do {
do {
$t11 = $l6 + 28; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l7 === $l9);
if ($t12) { break 1; }
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t13 = ($l4 === 0);
if ($t13) { break 2; }
$l4 = 2147483648 >> ((__clz32((__divu((($l7 + 4294967288) & 0xFFFFFFFF), $l4)))) & 31);
f488(($l6 + 36) & 0xFFFFFFFF, $l2, $l3, $l4);
$t14 = $l6 + 44; if ($t14 + 4 > $__hbN) __oob($t14);
$l8 = unpack('V', $__hbM, $t14)[1];
} while (false);
$t15 = $l0 + 12; $t16 = 0; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$l2 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t17 = $l0 + 4; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = ($l10 + $l8) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 8; $t22 = (($l2 < 8)) ? $l2 : (__mul32(($l4 >> (3 & 31)), 7)); if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
break 3;
} while (false);
f2995(1106044);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2933(($l6 + 8) & 0xFFFFFFFF, $l5);
$t23 = $l6 + 8; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l0 + 4; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l0; $t27 = 0; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$__hbG0 = ($l6 + 48) & 0xFFFFFFFF;
}

function f2648($l0, $l1, $l2) {
global $__hbM, $__hbN;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
f142();
$t1 = f138($l2, $l1);
$l1 = $t1;
} while (false);
$t2 = $l0 + 4; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
}

function f2649($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
f2806($l0, (((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF) >> (3 & 31));
$t2 = $l0 + 4; if ($t2 + 8 > $__hbN) __oob($t2);
$l3 = unpack('P', $__hbM, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f2650($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2650($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$l4 = ((unpack('V', $__hbM, $t0)[1]) + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
do {
while (true) {
$t4 = ($l5 === $l6);
if ($t4) { break 2; }
$t5 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = (($l5 + 4) & 0xFFFFFFFF); if ($t6 + 4 > $__hbN) __oob($t6);
f2781(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 24; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l4 + 16; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l2 + 16; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l4 + 8; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2 + 8; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l4; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l0 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l5 = unpack('V', $__hbM, $t16)[1];
$t17 = $l0; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l2 + 12; $t19 = unpack('V', $__hbM, $t17)[1]; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 8; $t21 = $l5; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
f2666(($l2 + 8) & 0xFFFFFFFF);
$t22 = $l1; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = (unpack('V', $__hbM, $t22)[1]); $t24 = $l3; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2651($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f2652($l0, (((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF) >> (3 & 31));
$t2 = $l0 + 4; if ($t2 + 8 > $__hbN) __oob($t2);
$l3 = unpack('P', $__hbM, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f2653($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2652($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2835($l0, $l2, $l1, 4, 8);
} while (false);
}

function f2653($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l4 === $l5);
if ($t4) { break 1; }
$t5 = $l0 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = ((unpack('V', $__hbM, $t6)[1]) + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = (($l5 - $l4) & 0xFFFFFFFF) >> (3 & 31);
$l2 = ($l2 + $l1) & 0xFFFFFFFF;
while (true) {
$t7 = $l6; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0; $t10 = ($l5 + (unpack('V', $__hbM, $t8)[1])) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = (($l4 + 4) & 0xFFFFFFFF); if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = (($l0 + 4) & 0xFFFFFFFF); $t13 = ($l5 + (unpack('V', $__hbM, $t11)[1])) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t14 = $l1;
if ($t14) { continue 1; }
break;
}
} while (false);
$t15 = $l3; $t16 = $l2; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
}

function f2654($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
while (true) {
f2655(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 2; }
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
do {
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l0; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l5 !== (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l1 + 24; if ($t6 + 4 > $__hbN) __oob($t6);
$l6 = ((unpack('V', $__hbM, $t6)[1]) + 1) & 0xFFFFFFFF;
f2652($l0, ($l6) ? $l6 : 4294967295);
} while (false);
$t7 = $l0 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l6 = ((unpack('V', $__hbM, $t7)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t8 = $l6 + 4; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l6; $t11 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; $t13 = ($l5 + 1) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2655($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2762(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
} while (false);
$t4 = $l0 + 4; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2656($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = (((unpack('V', $__hbM, $t2)[1]) - (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF) >> (2 & 31);
$l3 = (($l4 < $l3)) ? $l4 : $l3;
} while (false);
f1321($l0, $l3);
$t4 = $l0 + 4; if ($t4 + 8 > $__hbN) __oob($t4);
$l5 = unpack('P', $__hbM, $t4)[1];
$t5 = $l2 + 4; $t6 = ($l0 + 8) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 8; $t8 = __rotl64($l5, 32); if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
f2657($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

