<?php
namespace AstroValidation;
function f61($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
while (true) {
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
$t1 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t1) { break 1; }
f67($l0, $l1);
break 3;
} while (false);
do {
do {
do {
$t2 = (($l3 & 62) !== 8);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$l1 = ($l4 + 8) & 0xFFFFFFFF;
$t4 = (($l3 & 255) !== 8);
if ($t4) { break 2; }
f2604($l2, $l1);
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = ((unpack('V', $__hbM, $t5)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t6 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 4; }
$t8 = ($l3 === 0);
if ($t8) { break 4; }
do {
$t9 = $l1; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ((ord($__hbM[$t9])) === 255);
if ($t10) { break 1; }
f73($l0, $l1);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1064912);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t11 = $l2 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$l3 = ((unpack('V', $__hbM, $t11)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t12 = $l2 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
while (true) {
$t13 = ($l3 === 0);
if ($t13) { break 2; }
$t14 = $l1 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l5 = unpack('V', $__hbM, $t14)[1];
do {
do {
$t15 = $l1; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = ((ord($__hbM[$t15])) !== 1);
if ($t16) { break 1; }
f37($l0, ($l5 + 8) & 0xFFFFFFFF);
f73($l0, ($l5 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = $l5 + 36; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = ((ord($__hbM[$t17])) === 255);
if ($t18) { break 1; }
f33($l0, ($l5 + 36) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l4 + 24; if ($t19 + 4 > $__hbN) __oob($t19);
$l1 = unpack('V', $__hbM, $t19)[1];
$t20 = ($l1 === 0);
if ($t20) { break 2; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f62($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
f34($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
f49($l0, ($l1 + 20) & 0xFFFFFFFF);
}

function f63($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t2 = ($l2 !== 48);
if ($t2) { break 1; }
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
}

function f64($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l3 === 0);
if ($t2) { break 2; }
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$l5 = ($l4 + 8) & 0xFFFFFFFF;
do {
$t4 = $l1; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ord($__hbM[$t4]);
if ($t5) { break 1; }
f37($l0, $l5);
$l5 = ($l4 + 16) & 0xFFFFFFFF;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
f33($l0, $l5);
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f65($l0, $l1) {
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
f33($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f66($l0, $l1) {
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
f65($l0, ($l1 + 24) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f67($l0, $l1) {
global $__hbM, $__hbN;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } else { break 5; }
} while (false);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
f68($l0, unpack('V', $__hbM, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
f68($l0, unpack('V', $__hbM, $t3)[1]);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
f33($l0, ((unpack('V', $__hbM, $t4)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
f69($l0, unpack('V', $__hbM, $t5)[1]);
return;
} while (false);
f63($l0, $l1);
} while (false);
}

function f68($l0, $l1) {
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
f39($l0, ($l1 + 16) & 0xFFFFFFFF);
}

function f69($l0, $l1) {
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
}

function f70($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
$t0 = $l1 + 36; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
f32($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = __mul32((unpack('V', $__hbM, $t2)[1]), 24);
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
while (true) {
do {
do {
$t4 = ($l4 === 0);
if ($t4) { break 1; }
f33($l0, ($l3 + 8) & 0xFFFFFFFF);
$t5 = $l3 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l5 === 0);
if ($t6) { break 2; }
f34($l0, ($l5 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t7 = $l1 + 56; if ($t7 + 4 > $__hbN) __oob($t7);
f46($l0, ((unpack('V', $__hbM, $t7)[1]) + 8) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f71($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 3);
if ($t1) { break 1; }
$l0 = ($l0 + 4) & 0xFFFFFFFF;
while (true) {
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$l0 = ($l1 + 12) & 0xFFFFFFFF;
$t3 = $l1 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) === 1);
if ($t4) { continue 1; }
break;
}
} while (false);
}

function f72($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
f37($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
f32($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 20; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 1; }
f42($l0, $l2);
} while (false);
$t4 = $l1 + 24; if ($t4 + 4 > $__hbN) __oob($t4);
f41($l0, unpack('V', $__hbM, $t4)[1]);
do {
$t5 = $l1 + 28; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l1 === 0);
if ($t6) { break 1; }
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
}

function f73($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
f61($l0, ($l1 + 8) & 0xFFFFFFFF);
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
return;
} while (false);
f61($l0, $l1);
}

function f74($l0, $l1, $l2) {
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
$t0 = ($l1 < 2);
if ($t0) { break 1; }
do {
do {
do {
$t1 = $l0 + 32; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 28; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l0 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = (($l4 === $l5)) ? ((int)(((unpack('V', $__hbM, $t1)[1]) < (unpack('V', $__hbM, $t2)[1])))) : ((int)(($l4 < $l5)));
if ($t5) { break 1; }
$l4 = ($l0 + 52) & 0xFFFFFFFF;
$l5 = 2;
while (true) {
$t6 = ($l1 === $l5);
if ($t6) { break 5; }
$t7 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = (($l4 + 4294967276) & 0xFFFFFFFF); if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = (($l4 + 4294967292) & 0xFFFFFFFF); if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
$t10 = (($l4 + 4294967272) & 0xFFFFFFFF); if ($t10 + 4 > $__hbN) __oob($t10);
$l7 = unpack('V', $__hbM, $t10)[1];
$t11 = (($l6 === $l7)) ? ((int)(((unpack('V', $__hbM, $t7)[1]) < (unpack('V', $__hbM, $t8)[1])))) : ((int)(($l6 < $l7)));
if ($t11) { break 3; }
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l0 + 28) & 0xFFFFFFFF;
$l5 = 2;
while (true) {
$t12 = ($l1 === $l5);
if ($t12) { break 3; }
$t13 = (($l4 + 24) & 0xFFFFFFFF); if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = (($l4 + 4) & 0xFFFFFFFF); if ($t14 + 4 > $__hbN) __oob($t14);
$l7 = ($l4 + 20) & 0xFFFFFFFF;
$t15 = $l7; if ($t15 + 4 > $__hbN) __oob($t15);
$l6 = unpack('V', $__hbM, $t15)[1];
$t16 = $l4; if ($t16 + 4 > $__hbN) __oob($t16);
$l4 = unpack('V', $__hbM, $t16)[1];
$t17 = (((($l6 === $l4)) ? ((int)(((unpack('V', $__hbM, $t13)[1]) < (unpack('V', $__hbM, $t14)[1])))) : ((int)(($l6 < $l4)))) !== 1);
if ($t17) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f75($l0, $l1, 0, (((__clz32(($l1 | 1))) << (1 & 31)) & 0xFFFFFFFF) ^ 62, $l2);
break 2;
} while (false);
$l6 = $l1 >> (1 & 31);
f76($l3, $l0, $l6, $l6, 1064452);
$l4 = 0;
$t18 = $l3 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$l7 = unpack('V', $__hbM, $t18)[1];
$t19 = $l3; if ($t19 + 4 > $__hbN) __oob($t19);
$l5 = unpack('V', $__hbM, $t19)[1];
f76($l3, ((($l0 + (__mul32($l1, 20))) & 0xFFFFFFFF) + (__mul32(((0 - $l6) & 0xFFFFFFFF), 20))) & 0xFFFFFFFF, $l6, $l6, 1064468);
$t20 = $l3; if ($t20 + 4 > $__hbN) __oob($t20);
$l1 = ((((__mul32($l6, 20)) + (unpack('V', $__hbM, $t20)[1])) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
$t21 = $l3 + 4; if ($t21 + 4 > $__hbN) __oob($t21);
$l2 = unpack('V', $__hbM, $t21)[1];
$l0 = (int)(((($l6 + 4294967295) & 0xFFFFFFFF) < $l2));
do {
while (true) {
$t22 = ($l6 === $l4);
if ($t22) { break 3; }
$t23 = ($l7 === $l4);
if ($t23) { break 2; }
do {
$t24 = ($l0 === 0);
if ($t24) { break 1; }
f2834($l5, $l1, 5);
$l5 = ($l5 + 20) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967276) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f2967((($l4 ^ 4294967295) + $l6) & 0xFFFFFFFF, $l2, 1064500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l7, $l7, 1064484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f75($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
do {
while (true) {
do {
do {
do {
do {
do {
$t0 = ($l1 < 33);
if ($t0) { break 1; }
do {
$t1 = ($l3 !== 4294967295);
if ($t1) { break 1; }
f84($l0, $l1, $l0);
break 3;
} while (false);
$l6 = $l1 >> (3 & 31);
$l7 = ($l0 + (__mul32($l6, 140))) & 0xFFFFFFFF;
$l8 = ($l0 + (__mul32($l6, 80))) & 0xFFFFFFFF;
do {
do {
$t2 = ($l1 < 64);
if ($t2) { break 1; }
$t3 = f77($l0, $l8, $l7, $l6, $l4);
$l6 = $t3;
break 2;
} while (false);
$l6 = $l0;
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l9 = unpack('V', $__hbM, $t4)[1];
$t5 = $l8 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l10 = unpack('V', $__hbM, $t5)[1];
$t6 = $l0 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l11 = unpack('V', $__hbM, $t6)[1];
$t7 = $l8 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l12 = unpack('V', $__hbM, $t7)[1];
$l13 = (($l11 === $l12)) ? ((int)(($l9 < $l10))) : ((int)(($l11 < $l12)));
$t8 = $l7 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l14 = unpack('V', $__hbM, $t8)[1];
$t9 = $l7 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = (int)(($l9 < $l14));
$l9 = unpack('V', $__hbM, $t9)[1];
$t11 = ($l13 !== ((($l11 === $l9)) ? $t10 : ((int)(($l11 < $l9)))));
if ($t11) { break 1; }
$l6 = ($l13 ^ ((($l12 === $l9)) ? ((int)(($l10 < $l14))) : ((int)(($l12 < $l9))))) ? $l7 : $l8;
} while (false);
$l8 = ($l6 - $l0) & 0xFFFFFFFF;
$l7 = __divu($l8, 20);
$t12 = $l2;
if ($t12) { break 3; }
break 4;
} while (false);
f80($l0, $l1, $l4);
} while (false);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t13 = $l2 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$l8 = ($l0 + $l8) & 0xFFFFFFFF;
$t14 = $l8 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l2 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l6 = unpack('V', $__hbM, $t15)[1];
$t16 = $l8 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l8 = unpack('V', $__hbM, $t16)[1];
$t17 = (($l6 === $l8)) ? ((int)(((unpack('V', $__hbM, $t13)[1]) < (unpack('V', $__hbM, $t14)[1])))) : ((int)(($l6 < $l8)));
if ($t17) { break 1; }
$t18 = $l5; $t19 = $l4; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = f89($l0, $l1, $l7, $l5);
$l7 = $t20;
$l2 = ($l7 + 1) & 0xFFFFFFFF;
do {
$t21 = ($l7 >= $l1);
if ($t21) { break 1; }
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
$l0 = ($l0 + (__mul32($l2, 20))) & 0xFFFFFFFF;
$l2 = 0;
break 3;
} while (false);
f2958($l2, $l1, $l1, 1064388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = f90($l0, $l1, $l7, $l4);
f76($l5, $l0, $l1, $t22, 1064404);
$t23 = $l5 + 4; if ($t23 + 4 > $__hbN) __oob($t23);
$l7 = unpack('V', $__hbM, $t23)[1];
$t24 = $l5; if ($t24 + 4 > $__hbN) __oob($t24);
$l8 = unpack('V', $__hbM, $t24)[1];
$t25 = $l5 + 8; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l5 + 12; if ($t26 + 4 > $__hbN) __oob($t26);
f76($l5, unpack('V', $__hbM, $t25)[1], unpack('V', $__hbM, $t26)[1], 1, 1064420);
$t27 = $l5 + 4; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = ((unpack('V', $__hbM, $t27)[1]) === 0);
if ($t28) { break 3; }
$t29 = $l5 + 12; if ($t29 + 4 > $__hbN) __oob($t29);
$l1 = unpack('V', $__hbM, $t29)[1];
$t30 = $l5 + 8; if ($t30 + 4 > $__hbN) __oob($t30);
$l0 = unpack('V', $__hbM, $t30)[1];
$t31 = $l5; if ($t31 + 4 > $__hbN) __oob($t31);
$l6 = unpack('V', $__hbM, $t31)[1];
f75($l8, $l7, $l2, $l3, $l4);
$l2 = $l6;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967(0, 0, 1064436);
throw new \RuntimeException('wasm trap: unreachable');
}

function f76($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
do {
$t0 = ($l2 >= $l3);
if ($t0) { break 1; }
f2957(1064824, 19, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l3; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 12; $t6 = ($l2 - $l3) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 8; $t8 = ($l1 + (__mul32($l3, 20))) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
}

function f77($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = (($l3 & 536870904) === 0);
if ($t0) { break 1; }
$l3 = $l3 >> (3 & 31);
$l5 = __mul32($l3, 80);
$l6 = __mul32($l3, 140);
$t1 = f77($l0, ($l0 + $l5) & 0xFFFFFFFF, ($l0 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t1;
$t2 = f77($l1, ($l1 + $l5) & 0xFFFFFFFF, ($l1 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l1 = $t2;
$t3 = f77($l2, ($l2 + $l5) & 0xFFFFFFFF, ($l2 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l2 = $t3;
} while (false);
do {
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l0 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$l7 = (($l3 === $l4)) ? ((int)(($l5 < $l6))) : ((int)(($l3 < $l4)));
$t8 = $l2 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = (int)(($l5 < $l8));
$l5 = unpack('V', $__hbM, $t9)[1];
$t11 = ($l7 !== ((($l3 === $l5)) ? $t10 : ((int)(($l3 < $l5)))));
if ($t11) { break 1; }
$l0 = ($l7 ^ ((($l4 === $l5)) ? ((int)(($l6 < $l8))) : ((int)(($l4 < $l5))))) ? $l2 : $l1;
} while (false);
return $l0;
}

function f78($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = (($l1 + 4294967288) & 0xFFFFFFFF); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = (($l1 + 4294967284) & 0xFFFFFFFF); if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = (((($l4 === $l5)) ? ((int)(($l3 < (unpack('V', $__hbM, $t1)[1])))) : ((int)(($l4 < $l5)))) !== 1);
if ($t4) { break 1; }
$l5 = ($l1 + 4294967264) & 0xFFFFFFFF;
$t5 = $l1 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1; if ($t6 + 8 > $__hbN) __oob($t6);
$l8 = unpack('P', $__hbM, $t6)[1];
do {
while (true) {
$l1 = $l5;
$t7 = (($l1 + 28) & 0xFFFFFFFF); if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = (($l1 + 48) & 0xFFFFFFFF); $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = (($l1 + 20) & 0xFFFFFFFF); if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = (($l1 + 40) & 0xFFFFFFFF); $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$l5 = ($l1 + 12) & 0xFFFFFFFF;
$t13 = $l5; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = (($l1 + 32) & 0xFFFFFFFF); $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = ($l5 === $l0);
if ($t16) { break 2; }
$l5 = ($l1 + 4294967276) & 0xFFFFFFFF;
$t17 = (($l1 + 4) & 0xFFFFFFFF); if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1; if ($t18 + 4 > $__hbN) __oob($t18);
$l7 = unpack('V', $__hbM, $t18)[1];
$t19 = (($l4 === $l7)) ? ((int)(($l3 < (unpack('V', $__hbM, $t17)[1])))) : ((int)(($l4 < $l7)));
if ($t19) { continue 1; }
break;
}
} while (false);
$t20 = (($l1 + 28) & 0xFFFFFFFF); $t21 = $l6; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = (($l1 + 24) & 0xFFFFFFFF); $t23 = $l3; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = (($l1 + 20) & 0xFFFFFFFF); $t25 = $l4; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = (($l1 + 12) & 0xFFFFFFFF); $t27 = $l8; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
} while (false);
}

function f79($l0, $l1, $l2) {
global $__hbM, $__hbN;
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
$t0 = $l0 + 72; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 68; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 48; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$l4 = (($l3 === $l4)) ? ((int)(((unpack('V', $__hbM, $t0)[1]) < (unpack('V', $__hbM, $t1)[1])))) : ((int)(($l3 < $l4)));
$l5 = ($l0 + (($l4) ? 40 : 60)) & 0xFFFFFFFF;
$t4 = $l0 + 32; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 28; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = unpack('V', $__hbM, $t6)[1];
$t7 = $l0 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l6 = unpack('V', $__hbM, $t7)[1];
$l6 = (($l3 === $l6)) ? ((int)(((unpack('V', $__hbM, $t4)[1]) < (unpack('V', $__hbM, $t5)[1])))) : ((int)(($l3 < $l6)));
$l3 = ($l0 + (__mul32(($l6 ^ 1), 20))) & 0xFFFFFFFF;
$l4 = ($l0 + (($l4) ? 60 : 40)) & 0xFFFFFFFF;
$t8 = $l4 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = ($l0 + (__mul32($l6, 20))) & 0xFFFFFFFF;
$t9 = $l0 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l4 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
$t11 = $l0 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = unpack('V', $__hbM, $t11)[1];
$l8 = (($l6 === $l7)) ? ((int)(((unpack('V', $__hbM, $t8)[1]) < (unpack('V', $__hbM, $t9)[1])))) : ((int)(($l6 < $l7)));
$t12 = $l5 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l3 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l5 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l6 = unpack('V', $__hbM, $t14)[1];
$t15 = $l3 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l7 = unpack('V', $__hbM, $t15)[1];
$l9 = (($l6 === $l7)) ? ((int)(((unpack('V', $__hbM, $t12)[1]) < (unpack('V', $__hbM, $t13)[1])))) : ((int)(($l6 < $l7)));
$l6 = ($l9) ? $l5 : (($l8) ? $l3 : $l4);
$t16 = $l6 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$l10 = unpack('V', $__hbM, $t16)[1];
$l7 = ($l8) ? $l0 : (($l9) ? $l4 : $l3);
$t17 = $l7 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$l11 = unpack('V', $__hbM, $t17)[1];
$t18 = $l6 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$l12 = unpack('V', $__hbM, $t18)[1];
$t19 = $l7 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$l13 = unpack('V', $__hbM, $t19)[1];
$l0 = ($l8) ? $l4 : $l0;
$t20 = $l0 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l1 + 16; $t22 = unpack('V', $__hbM, $t20)[1]; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 8; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l1 + 8; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l0; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l1; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$l4 = (($l12 === $l13)) ? ((int)(($l10 < $l11))) : ((int)(($l12 < $l13)));
$l0 = ($l4) ? $l6 : $l7;
$t29 = $l0 + 16; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l1 + 36; $t31 = unpack('V', $__hbM, $t29)[1]; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 8; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l1 + 28; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l0; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l1 + 20; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$l0 = ($l4) ? $l7 : $l6;
$t38 = $l0 + 16; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = $l1 + 56; $t40 = unpack('V', $__hbM, $t38)[1]; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 8; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l1 + 48; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
$t44 = $l0; if ($t44 + 8 > $__hbN) __oob($t44);
$t45 = $l1 + 40; $t46 = unpack('P', $__hbM, $t44)[1]; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
$l0 = ($l9) ? $l3 : $l5;
$t47 = $l0; if ($t47 + 8 > $__hbN) __oob($t47);
$t48 = $l1 + 60; $t49 = unpack('P', $__hbM, $t47)[1]; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
$t50 = $l0 + 8; if ($t50 + 8 > $__hbN) __oob($t50);
$t51 = $l1 + 68; $t52 = unpack('P', $__hbM, $t50)[1]; if ($t51 + 8 > $__hbN) __oob($t51);
__st64($__hbM, $t51, $t52);
$t53 = $l0 + 16; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l1 + 76; $t55 = unpack('V', $__hbM, $t53)[1]; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
}

function f80($l0, $l1, $l2) {
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 960) & 0xFFFFFFFF;
$__hbG0 = $l3;
f81($l0, $l1, $l3, 48, $l3);
$__hbG0 = ($l3 + 960) & 0xFFFFFFFF;
}

function f81($l0, $l1, $l2, $l3, $l4) {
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
$l16 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
$t0 = ($l1 < 2);
if ($t0) { break 1; }
do {
$t1 = ($l3 < (($l1 + 16) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l6 = 1;
$l7 = $l1 >> (1 & 31);
$l8 = __mul32($l7, 20);
$l3 = ($l2 + $l8) & 0xFFFFFFFF;
$l8 = ($l0 + $l8) & 0xFFFFFFFF;
do {
do {
$t2 = ($l1 <= 7);
if ($t2) { break 1; }
f79($l0, $l2, $l3);
f79($l8, $l3, $l3);
$l6 = 4;
break 2;
} while (false);
$t3 = $l0 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 16; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l2 + 8; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l0; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l2; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l8; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l3; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l8 + 8; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l3 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l8 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l3 + 16; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$l9 = 0;
$t21 = $l5 + 8; $t22 = 0; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$l10 = (0 - $l6) & 0xFFFFFFFF;
$l3 = __mul32($l6, 20);
$l11 = ($l2 + $l3) & 0xFFFFFFFF;
$l12 = ($l0 + $l3) & 0xFFFFFFFF;
$t23 = $l5 + 12; $t24 = $l7; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$l13 = ($l1 - $l7) & 0xFFFFFFFF;
$l14 = ($l5 + 8) & 0xFFFFFFFF;
while (true) {
do {
do {
$t25 = ($l9 === 2);
if ($t25) { break 1; }
$t26 = (($l14 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t26 + 4 > $__hbN) __oob($t26);
$l3 = unpack('V', $__hbM, $t26)[1];
$l8 = ($l3) ? $l13 : $l7;
$l15 = ($l10 + ((($l8 > $l6)) ? $l8 : $l6)) & 0xFFFFFFFF;
$l16 = __mul32($l3, 20);
$l3 = ($l11 + $l16) & 0xFFFFFFFF;
$l8 = ($l12 + $l16) & 0xFFFFFFFF;
$l16 = ($l2 + $l16) & 0xFFFFFFFF;
while (true) {
$t27 = ($l15 === 0);
if ($t27) { break 3; }
$t28 = $l8 + 16; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l3 + 16; $t30 = unpack('V', $__hbM, $t28)[1]; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l8 + 8; if ($t31 + 8 > $__hbN) __oob($t31);
$t32 = $l3 + 8; $t33 = unpack('P', $__hbM, $t31)[1]; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$t34 = $l8; if ($t34 + 8 > $__hbN) __oob($t34);
$t35 = $l3; $t36 = unpack('P', $__hbM, $t34)[1]; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
f78($l16, $l3, $l3);
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 20) & 0xFFFFFFFF;
$l8 = ($l8 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f82($l2, $l1, $l0, $l3);
break 4;
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f82($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ((__mul32($l1, 20)) + 4294967276) & 0xFFFFFFFF;
$l5 = ($l2 + $l4) & 0xFFFFFFFF;
$l6 = ($l0 + $l4) & 0xFFFFFFFF;
$l7 = $l1 >> (1 & 31);
$l4 = ($l0 + (__mul32($l7, 20))) & 0xFFFFFFFF;
$l8 = ($l4 + 4294967276) & 0xFFFFFFFF;
do {
while (true) {
do {
$t0 = $l7;
if ($t0) { break 1; }
$l8 = ($l8 + 20) & 0xFFFFFFFF;
do {
$t1 = (($l1 & 1) === 0);
if ($t1) { break 1; }
$l7 = (int)(($l0 < $l8));
$l5 = ($l7) ? $l0 : $l4;
$t2 = $l5 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 16; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l5 + 8; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l2 + 8; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l5; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l2; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$l4 = ($l4 + (__mul32(((int)(($l0 >= $l8))), 20))) & 0xFFFFFFFF;
$l0 = ($l0 + (__mul32($l7, 20))) & 0xFFFFFFFF;
} while (false);
do {
$t11 = ($l0 !== $l8);
if ($t11) { break 1; }
$t12 = ($l4 === (($l6 + 20) & 0xFFFFFFFF));
if ($t12) { break 4; }
} while (false);
f3005();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l4 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l4 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l9 = unpack('V', $__hbM, $t15)[1];
$t16 = $l0 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l10 = unpack('V', $__hbM, $t16)[1];
$l9 = (($l9 === $l10)) ? ((int)(((unpack('V', $__hbM, $t13)[1]) < (unpack('V', $__hbM, $t14)[1])))) : ((int)(($l9 < $l10)));
$l10 = ($l9) ? $l4 : $l0;
$t17 = $l10; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l2; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l10 + 8; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l2 + 8; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l10 + 16; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l2 + 16; $t25 = unpack('V', $__hbM, $t23)[1]; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l6 + 12; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = $l8 + 12; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l6 + 8; if ($t28 + 4 > $__hbN) __oob($t28);
$l10 = unpack('V', $__hbM, $t28)[1];
$t29 = $l8 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$l11 = unpack('V', $__hbM, $t29)[1];
$l10 = (($l10 === $l11)) ? ((int)(((unpack('V', $__hbM, $t26)[1]) < (unpack('V', $__hbM, $t27)[1])))) : ((int)(($l10 < $l11)));
$l11 = ($l10) ? $l8 : $l6;
$t30 = $l11 + 16; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l5 + 16; $t32 = unpack('V', $__hbM, $t30)[1]; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l11 + 8; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l5 + 8; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = $l11; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l5; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
$l4 = ($l4 + (__mul32($l9, 20))) & 0xFFFFFFFF;
$l8 = ($l8 + (__mul32(((0 - $l10) & 0xFFFFFFFF), 20))) & 0xFFFFFFFF;
$l6 = ((((__mul32($l10, 20)) + $l6) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
$l0 = ($l0 + (__mul32(($l9 ^ 1), 20))) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f83($l0, $l1, $l2, $l3) {
do {
do {
$t0 = ((($l2 + 4294967295) & 0xFFFFFFFF) >= $l1);
if ($t0) { break 1; }
$l1 = __mul32($l1, 20);
$l2 = __mul32($l2, 20);
while (true) {
$t1 = ($l1 === $l2);
if ($t1) { break 3; }
f78($l0, ($l0 + $l2) & 0xFFFFFFFF, $l2);
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f84($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$l4 = (($l1 >> (1 & 31)) + $l1) & 0xFFFFFFFF;
do {
while (true) {
$t0 = ($l4 === 0);
if ($t0) { break 2; }
do {
do {
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l5 = (int)(($l4 < $l1));
$t1 = $l5;
if ($t1) { break 1; }
$l6 = ($l4 - $l1) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = ($l0 + (__mul32($l4, 20))) & 0xFFFFFFFF;
$t2 = $l7 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l7 + 8; if ($t3 + 8 > $__hbN) __oob($t3);
$l11 = unpack('P', $__hbM, $t3)[1];
$t4 = $l0; if ($t4 + 8 > $__hbN) __oob($t4);
$l12 = unpack('P', $__hbM, $t4)[1];
$t5 = $l7; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0 + 8; if ($t8 + 8 > $__hbN) __oob($t8);
$l13 = unpack('P', $__hbM, $t8)[1];
$t9 = $l0 + 8; $t10 = $l11; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l0 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l8 = unpack('V', $__hbM, $t11)[1];
$t12 = $l0 + 16; $t13 = $l6; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l7; $t15 = $l12; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l7 + 8; $t17 = $l13; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l7 + 16; $t19 = $l8; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$l6 = 0;
} while (false);
$l8 = ($l5) ? $l4 : $l1;
while (true) {
$l5 = ($l6 << (1 & 31)) & 0xFFFFFFFF;
$l7 = $l5 | 1;
$t20 = ($l7 >= $l8);
if ($t20) { continue 2; }
do {
$l5 = ($l5 + 2) & 0xFFFFFFFF;
$t21 = ($l5 >= $l8);
if ($t21) { break 1; }
$l9 = ($l0 + (__mul32($l7, 20))) & 0xFFFFFFFF;
$t22 = $l9 + 12; if ($t22 + 4 > $__hbN) __oob($t22);
$l5 = ($l0 + (__mul32($l5, 20))) & 0xFFFFFFFF;
$t23 = $l5 + 12; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l9 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$l9 = unpack('V', $__hbM, $t24)[1];
$t25 = $l5 + 8; if ($t25 + 4 > $__hbN) __oob($t25);
$l5 = unpack('V', $__hbM, $t25)[1];
$l7 = ($l7 + ((($l9 === $l5)) ? ((int)(((unpack('V', $__hbM, $t22)[1]) < (unpack('V', $__hbM, $t23)[1])))) : ((int)(($l9 < $l5))))) & 0xFFFFFFFF;
} while (false);
$l6 = ($l0 + (__mul32($l6, 20))) & 0xFFFFFFFF;
$t26 = $l6 + 12; if ($t26 + 4 > $__hbN) __oob($t26);
$l5 = ($l0 + (__mul32($l7, 20))) & 0xFFFFFFFF;
$t27 = $l5 + 12; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l6 + 8; if ($t28 + 4 > $__hbN) __oob($t28);
$l9 = unpack('V', $__hbM, $t28)[1];
$t29 = $l5 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$l10 = unpack('V', $__hbM, $t29)[1];
$t30 = (((($l9 === $l10)) ? ((int)(((unpack('V', $__hbM, $t26)[1]) < (unpack('V', $__hbM, $t27)[1])))) : ((int)(($l9 < $l10)))) !== 1);
if ($t30) { continue 2; }
f2834($l6, $l5, 5);
$l6 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f85($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 8; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = $l1;
if ($t2) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t3 = $l4 + 16; $t4 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 12; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 20; $t8 = ($l4 + 8) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l4 + 40; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l4 + 32; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l0; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l4 + 24; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l4 + 60; $t19 = 0; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$l3 = ($l0 + 20) & 0xFFFFFFFF;
$t20 = $l4 + 56; $t21 = $l3; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 48; $t23 = $l0; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$l0 = ($l0 + (__mul32($l1, 20))) & 0xFFFFFFFF;
$t24 = $l4 + 52; $t25 = ($l4 + 24) & 0xFFFFFFFF; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
while (true) {
do {
$t26 = ($l3 < $l0);
if ($t26) { break 1; }
$t27 = $l4 + 8; if ($t27 + 4 > $__hbN) __oob($t27);
$l0 = ((unpack('V', $__hbM, $t27)[1]) + (__mul32($l1, 20))) & 0xFFFFFFFF;
do {
while (true) {
$t28 = ($l3 === $l0);
if ($t28) { break 2; }
f86(($l4 + 12) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t29 = $l4 + 56; if ($t29 + 4 > $__hbN) __oob($t29);
$l3 = unpack('V', $__hbM, $t29)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = $l4 + 52; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l4 + 56; $t32 = unpack('V', $__hbM, $t30)[1]; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
f86(($l4 + 12) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t33 = $l4 + 60; if ($t33 + 4 > $__hbN) __oob($t33);
$l3 = unpack('V', $__hbM, $t33)[1];
break 3;
} while (false);
f86(($l4 + 12) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t34 = $l4 + 56; if ($t34 + 4 > $__hbN) __oob($t34);
$l3 = unpack('V', $__hbM, $t34)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l3;
}

function f86($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$l3 = ((unpack('V', $__hbM, $t1)[1]) + (__mul32($l2, 20))) & 0xFFFFFFFF;
$t3 = $l3 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$l10 = unpack('P', $__hbM, $t4)[1];
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$t6 = $l5 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l6 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l0 = unpack('V', $__hbM, $t7)[1];
$t8 = $l0 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l7 = unpack('V', $__hbM, $t8)[1];
$t9 = $l0 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l8 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l5 = unpack('V', $__hbM, $t10)[1];
$t11 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$l9 = unpack('V', $__hbM, $t11)[1];
$t12 = $l3; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l9; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l9 + 8; $t16 = $l10; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l9 + 16; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l3; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l0 + 8; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l3 + 8; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l0 + 16; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l3 + 16; $t27 = unpack('V', $__hbM, $t25)[1]; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 12; $t29 = ($l2 + ((($l5 === $l8)) ? ((int)(($l6 >= $l7))) : ((int)(($l5 >= $l8))))) & 0xFFFFFFFF; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1; $t31 = $l0; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 8; $t33 = ($l0 + 20) & 0xFFFFFFFF; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
}

function f87($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 8; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = $l1;
if ($t2) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t3 = $l4 + 16; $t4 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 12; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 20; $t8 = ($l4 + 8) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l4 + 40; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l4 + 32; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l0; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l4 + 24; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l4 + 60; $t19 = 0; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$l3 = ($l0 + 20) & 0xFFFFFFFF;
$t20 = $l4 + 56; $t21 = $l3; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 48; $t23 = $l0; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$l0 = ($l0 + (__mul32($l1, 20))) & 0xFFFFFFFF;
$t24 = $l4 + 52; $t25 = ($l4 + 24) & 0xFFFFFFFF; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
while (true) {
do {
$t26 = ($l3 < $l0);
if ($t26) { break 1; }
$t27 = $l4 + 8; if ($t27 + 4 > $__hbN) __oob($t27);
$l0 = ((unpack('V', $__hbM, $t27)[1]) + (__mul32($l1, 20))) & 0xFFFFFFFF;
do {
while (true) {
$t28 = ($l3 === $l0);
if ($t28) { break 2; }
f88(($l4 + 12) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t29 = $l4 + 56; if ($t29 + 4 > $__hbN) __oob($t29);
$l3 = unpack('V', $__hbM, $t29)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = $l4 + 52; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l4 + 56; $t32 = unpack('V', $__hbM, $t30)[1]; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
f88(($l4 + 12) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t33 = $l4 + 60; if ($t33 + 4 > $__hbN) __oob($t33);
$l3 = unpack('V', $__hbM, $t33)[1];
break 3;
} while (false);
f88(($l4 + 12) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t34 = $l4 + 56; if ($t34 + 4 > $__hbN) __oob($t34);
$l3 = unpack('V', $__hbM, $t34)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l3;
}

function f88($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$l3 = ((unpack('V', $__hbM, $t1)[1]) + (__mul32($l2, 20))) & 0xFFFFFFFF;
$t3 = $l3 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$l10 = unpack('P', $__hbM, $t4)[1];
$t5 = $l1 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$t6 = $l5 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l6 = unpack('V', $__hbM, $t6)[1];
$t7 = $l0 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l0 = unpack('V', $__hbM, $t7)[1];
$t8 = $l0 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l7 = unpack('V', $__hbM, $t8)[1];
$t9 = $l0 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l0 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l8 = unpack('V', $__hbM, $t10)[1];
$t11 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$l9 = unpack('V', $__hbM, $t11)[1];
$t12 = $l3; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l9; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l9 + 8; $t16 = $l10; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l9 + 16; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l3; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l5 + 8; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l3 + 8; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l5 + 16; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l3 + 16; $t27 = unpack('V', $__hbM, $t25)[1]; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 12; $t29 = ($l2 + ((($l8 === $l0)) ? ((int)(($l6 < $l7))) : ((int)(($l8 < $l0))))) & 0xFFFFFFFF; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1; $t31 = $l5; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 8; $t33 = ($l5 + 20) & 0xFFFFFFFF; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
}

function f89($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
$t0 = $l1;
if ($t0) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
do {
$t1 = ($l2 >= $l1);
if ($t1) { break 1; }
$l2 = ($l0 + (__mul32($l2, 20))) & 0xFFFFFFFF;
$t2 = $l2 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 8 > $__hbN) __oob($t3);
$l7 = unpack('P', $__hbM, $t3)[1];
$t4 = $l0; if ($t4 + 8 > $__hbN) __oob($t4);
$l8 = unpack('P', $__hbM, $t4)[1];
$t5 = $l2; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0 + 8; if ($t8 + 8 > $__hbN) __oob($t8);
$l9 = unpack('P', $__hbM, $t8)[1];
$t9 = $l0 + 8; $t10 = $l7; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l0 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l6 = unpack('V', $__hbM, $t11)[1];
$t12 = $l0 + 16; $t13 = $l5; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2; $t15 = $l8; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 8; $t17 = $l9; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l2 + 16; $t19 = $l6; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
f76($l4, $l0, $l1, 1, 1064356);
$t20 = $l4 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = ((unpack('V', $__hbM, $t20)[1]) === 0);
if ($t21) { break 2; }
$t22 = $l4 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l4 + 12; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l4; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = f85(unpack('V', $__hbM, $t22)[1], unpack('V', $__hbM, $t23)[1], unpack('V', $__hbM, $t24)[1], $l3);
$l2 = $t25;
$t26 = ($l2 >= $l1);
if ($t26) { break 1; }
$l1 = ($l0 + (__mul32($l2, 20))) & 0xFFFFFFFF;
$t27 = $l1 + 16; if ($t27 + 4 > $__hbN) __oob($t27);
$l3 = unpack('V', $__hbM, $t27)[1];
$t28 = $l1 + 8; if ($t28 + 8 > $__hbN) __oob($t28);
$l7 = unpack('P', $__hbM, $t28)[1];
$t29 = $l0; if ($t29 + 8 > $__hbN) __oob($t29);
$l8 = unpack('P', $__hbM, $t29)[1];
$t30 = $l1; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l0 + 8; if ($t33 + 8 > $__hbN) __oob($t33);
$l9 = unpack('P', $__hbM, $t33)[1];
$t34 = $l0 + 8; $t35 = $l7; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = $l0 + 16; if ($t36 + 4 > $__hbN) __oob($t36);
$l5 = unpack('V', $__hbM, $t36)[1];
$t37 = $l0 + 16; $t38 = $l3; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1; $t40 = $l8; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l1 + 8; $t42 = $l9; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$t43 = $l1 + 16; $t44 = $l5; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
break 3;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967(0, 0, 1064372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l2;
}

function f90($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
$t0 = $l1;
if ($t0) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
do {
$t1 = ($l2 >= $l1);
if ($t1) { break 1; }
$l2 = ($l0 + (__mul32($l2, 20))) & 0xFFFFFFFF;
$t2 = $l2 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 8 > $__hbN) __oob($t3);
$l7 = unpack('P', $__hbM, $t3)[1];
$t4 = $l0; if ($t4 + 8 > $__hbN) __oob($t4);
$l8 = unpack('P', $__hbM, $t4)[1];
$t5 = $l2; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0 + 8; if ($t8 + 8 > $__hbN) __oob($t8);
$l9 = unpack('P', $__hbM, $t8)[1];
$t9 = $l0 + 8; $t10 = $l7; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l0 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l6 = unpack('V', $__hbM, $t11)[1];
$t12 = $l0 + 16; $t13 = $l5; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2; $t15 = $l8; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 8; $t17 = $l9; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l2 + 16; $t19 = $l6; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
f76($l4, $l0, $l1, 1, 1064356);
$t20 = $l4 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = ((unpack('V', $__hbM, $t20)[1]) === 0);
if ($t21) { break 2; }
$t22 = $l4 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l4 + 12; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l4; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = f87(unpack('V', $__hbM, $t22)[1], unpack('V', $__hbM, $t23)[1], unpack('V', $__hbM, $t24)[1], $l3);
$l2 = $t25;
$t26 = ($l2 >= $l1);
if ($t26) { break 1; }
$l1 = ($l0 + (__mul32($l2, 20))) & 0xFFFFFFFF;
$t27 = $l1 + 16; if ($t27 + 4 > $__hbN) __oob($t27);
$l3 = unpack('V', $__hbM, $t27)[1];
$t28 = $l1 + 8; if ($t28 + 8 > $__hbN) __oob($t28);
$l7 = unpack('P', $__hbM, $t28)[1];
$t29 = $l0; if ($t29 + 8 > $__hbN) __oob($t29);
$l8 = unpack('P', $__hbM, $t29)[1];
$t30 = $l1; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l0 + 8; if ($t33 + 8 > $__hbN) __oob($t33);
$l9 = unpack('P', $__hbM, $t33)[1];
$t34 = $l0 + 8; $t35 = $l7; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = $l0 + 16; if ($t36 + 4 > $__hbN) __oob($t36);
$l5 = unpack('V', $__hbM, $t36)[1];
$t37 = $l0 + 16; $t38 = $l3; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1; $t40 = $l8; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l1 + 8; $t42 = $l9; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$t43 = $l1 + 16; $t44 = $l5; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
break 3;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967(0, 0, 1064372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l2;
}

function f91($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } else { break 6; }
} while (false);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 1; if ($t3 + 1 > $__hbN) __oob($t3);
$l0 = ord($__hbM[$t3]);
f199(unpack('V', $__hbM, $t2)[1], ($l0) ? 1064683 : 1064678, ($l0) ? 4 : 5);
$t4 = $l2 + 28; $t5 = 255; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = f0(($l2 + 28) & 0xFFFFFFFF);
$l3 = $t6;
break 7;
} while (false);
$t7 = f92(($l0 + 8) & 0xFFFFFFFF, $l1);
$l3 = $t7;
break 6;
} while (false);
$t8 = $l0 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = f93($l1, unpack('V', $__hbM, $t8)[1], unpack('V', $__hbM, $t9)[1]);
$l3 = $t10;
break 5;
} while (false);
$t11 = f94($l1, ($l0 + 4) & 0xFFFFFFFF);
$l3 = $t11;
break 4;
} while (false);
$t12 = $l0 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$l4 = unpack('V', $__hbM, $t12)[1];
$l5 = 1;
$t13 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
f199(unpack('V', $__hbM, $t13)[1], 1064688, 1);
$t14 = $l2 + 28; $t15 = 255; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = f0(($l2 + 28) & 0xFFFFFFFF);
$l3 = $t16;
$t17 = $l3;
if ($t17) { break 3; }
do {
$t18 = $l4;
if ($t18) { break 1; }
f95(($l2 + 28) & 0xFFFFFFFF, $l1);
$t19 = f0(($l2 + 28) & 0xFFFFFFFF);
$l3 = $t19;
$t20 = $l3;
if ($t20) { break 4; }
$l5 = 0;
} while (false);
$t21 = $l2 + 24; $t22 = $l5; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l2 + 20; $t24 = $l1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 8; if ($t25 + 4 > $__hbN) __oob($t25);
$l3 = unpack('V', $__hbM, $t25)[1];
$t26 = $l0 + 4; if ($t26 + 4 > $__hbN) __oob($t26);
$l0 = unpack('V', $__hbM, $t26)[1];
$t27 = $l2 + 60; $t28 = ($l0) ? $l4 : 0; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 56; $t30 = $l3; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 52; $t32 = $l0; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 48; $t34 = 0; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$l1 = (int)(($l0 !== 0));
$t35 = $l2 + 44; $t36 = $l1; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 40; $t38 = $l3; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 36; $t40 = $l0; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 32; $t42 = 0; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 28; $t44 = $l1; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
while (true) {
f155(($l2 + 8) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$t45 = $l2 + 8; if ($t45 + 4 > $__hbN) __oob($t45);
$l0 = unpack('V', $__hbM, $t45)[1];
$t46 = ($l0 === 0);
if ($t46) { break 3; }
$t47 = $l2 + 12; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = f96(($l2 + 20) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t47)[1]);
$l3 = $t48;
$t49 = ($l3 === 0);
if ($t49) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f97(($l2 + 28) & 0xFFFFFFFF, $l1);
$t50 = f0(($l2 + 28) & 0xFFFFFFFF);
$l3 = $t50;
break 2;
} while (false);
do {
$t51 = $l2 + 24; if ($t51 + 1 > $__hbN) __oob($t51);
$t52 = ord($__hbM[$t51]);
if ($t52) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t53 = $l2 + 20; if ($t53 + 4 > $__hbN) __oob($t53);
f95(($l2 + 28) & 0xFFFFFFFF, unpack('V', $__hbM, $t53)[1]);
$t54 = f0(($l2 + 28) & 0xFFFFFFFF);
$l3 = $t54;
} while (false);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l3;
}

